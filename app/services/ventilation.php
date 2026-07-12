<?php
// Service Ventilation - Algorithme procédural de ventilation des cotisations

require_once ROOT_PATH . '/app/models/apprenant.php';
require_once ROOT_PATH . '/app/models/paiement.php';

/**
 * Ventile un versement sur les cotisations d'un apprenant
 */
function ventiler_paiement(int $id_apprenant, int $montant, bool $sauvegarder = false, string $date = '', string $mode = 'Espèces'): array {
    $student = get_student_by_id($id_apprenant);
    if (!$student) {
        return ['success' => false, 'message' => "Apprenant non trouvé."];
    }

    $montantRestant = $montant;
    $allocations = [];
    $totalAlloue = 0;
    
    $weeks = $student['weeks'];
    
    // Règle de ventilation : déduire le montant sur les semaines impayées (du plus ancien au plus récent)
    // Nous passons en revue les semaines 1 à 40
    for ($w = 1; $w <= 40; $w++) {
        if ($weeks[$w] === 'unpaid') {
            if ($montantRestant >= 5000) {
                $allocations[] = [
                    'target' => "Semaine " . $w,
                    'dueBefore' => "5 000 CFA",
                    'allocated' => "5 000 CFA",
                    'status' => "Payé"
                ];
                
                if ($sauvegarder) {
                    $weeks[$w] = 'paid';
                }
                
                $montantRestant -= 5000;
                $totalAlloue += 5000;
            } else {
                // Reliquat insuffisant pour payer une semaine entière
                break;
            }
        }
    }
    
    // Si reliquat après avoir payé toutes les dettes possibles, on l'alloue en don libre
    if ($montantRestant > 0) {
        $allocations[] = [
            'target' => "Don Libre / Cotisation Spéciale",
            'dueBefore' => "Libre",
            'allocated' => number_format($montantRestant) . " CFA",
            'status' => "Validé"
        ];
        $totalAlloue += $montantRestant;
        $montantRestant = 0;
    }

    if ($sauvegarder) {
        // Mettre à jour la fiche de l'apprenant
        $student['weeks'] = $weeks;
        $student['paid'] += $totalAlloue;
        
        // Recalculer le montant des retards cumulés (semaines impayées de 1 à 30)
        $nouveauRetard = 0;
        for ($w = 1; $w <= 30; $w++) {
            if ($weeks[$w] === 'unpaid') {
                $nouveauRetard += 5000;
            }
        }
        $student['due'] = $nouveauRetard;
        $student['status'] = ($nouveauRetard === 0) ? 'À jour' : 'En retard';
        
        update_student($id_apprenant, $student);
        
        // Créer les logs pour le journal d'activité
        $splitParts = [];
        foreach ($allocations as $alloc) {
            if (strpos($alloc['target'], 'Semaine') !== false) {
                $splitParts[] = $alloc['target'];
            }
        }
        $splitText = empty($splitParts) ? "Don libre" : implode(', ', $splitParts);
        
        if (empty($date)) {
            $date = date('Y-m-d');
        }

        // Ajouter la transaction au journal de session
        add_activity([
            'date' => date('d M Y', strtotime($date)),
            'student' => $student['name'],
            'amount' => $totalAlloue,
            'split' => $splitText,
            'mode' => $mode,
            'type' => 'payment',
            'title' => $student['name'],
            'subtitle' => empty($splitParts) ? 'Don Libre' : 'Semaines réglées : ' . $splitText
        ]);
    }

    return [
        'success' => true,
        'allocations' => $allocations,
        'totalAllocated' => $totalAlloue
    ];
}

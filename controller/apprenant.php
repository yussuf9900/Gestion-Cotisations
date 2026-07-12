<?php
// Contrôleur Apprenant Procédural

require_once 'model/apprenant.php';
require_once 'model/paiement.php';

/**
 * Charge l'espace personnel de l'apprenant connecté
 */
function apprenant_dashboard(): void {
    check_role('apprenant');

    $user = $_SESSION['user'];
    $student = get_student_by_matricule($user['matricule']);

    if (!$student) {
        // Profil de secours si l'apprenant n'est pas initialisé
        $student = [
            'name' => $user['name'],
            'matricule' => $user['matricule'],
            'class' => 'N/A',
            'paid' => 0,
            'due' => 0,
            'status' => 'À jour',
            'weeks' => array_fill(1, 40, 'unpaid')
        ];
    }

    // Filtrer le journal d'activité pour n'extraire que ses propres paiements
    $activities = get_all_activities();
    $personalHistory = [];
    foreach ($activities as $act) {
        if ($act['student'] === $student['name']) {
            $personalHistory[] = $act;
        }
    }

    render_view('apprenant/dashboard', [
        'student' => $student,
        'history' => $personalHistory,
        'user' => $user
    ], 'layout');
}

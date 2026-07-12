<?php
// Modèle Campagne - Fonctions d'accès aux cotisations spéciales en Session

/**
 * Récupère toutes les campagnes
 */
function get_all_campaigns(): array {
    return $_SESSION['campaigns'] ?? [];
}

/**
 * Récupère une campagne par son ID
 */
function get_campaign_by_id(int $id): ?array {
    $campaigns = get_all_campaigns();
    return $campaigns[$id] ?? null;
}

/**
 * Crée une nouvelle campagne
 */
function create_campaign(array $data): array {
    $campaigns = get_all_campaigns();
    
    $nextId = empty($campaigns) ? 1 : max(array_keys($campaigns)) + 1;
    $type = $data['type'];
    
    $target = 0;
    $endDate = '';
    $daysLeft = 7;
    $desc = htmlspecialchars($data['desc'] ?? '');

    if ($type === 'Cas Social (Décès)') {
        // Règle métier : Date limite stricte de 7 jours
        $endDate = date('d M Y', strtotime('+7 days'));
        $daysLeft = 7;
        $target = 250000;
        if (empty($desc)) {
            $desc = "Campagne de solidarité suite à un décès. Les participations sont libres et récoltées sur 7 jours.";
        }
    } elseif ($type === 'Anniversaire') {
        // Règle métier : Dernière semaine du mois, participation fixe
        $target = 2000;
        $lastDayOfMonth = date('Y-m-t');
        $endDate = date('d M Y', strtotime($lastDayOfMonth));
        
        $diff = strtotime($lastDayOfMonth) - time();
        $daysLeft = max(1, ceil($diff / (60 * 60 * 24)));
        if (empty($desc)) {
            $desc = "Cotisation d'anniversaire du mois en cours. Montant fixe : 2 000 CFA.";
        }
    } else {
        // Autre événement : date et objectif personnalisés
        $target = intval($data['target'] ?? 5000);
        $endDateInput = $data['deadline'] ?? date('Y-m-d', strtotime('+30 days'));
        $endDate = date('d M Y', strtotime($endDateInput));
        
        $diff = strtotime($endDateInput) - time();
        $daysLeft = max(1, ceil($diff / (60 * 60 * 24)));
        if (empty($desc)) {
            $desc = "Campagne de financement exceptionnelle. Montant requis : " . number_format($target) . " CFA.";
        }
    }

    $newCampaign = [
        'id' => $nextId,
        'name' => htmlspecialchars($data['name']),
        'desc' => $desc,
        'type' => $type,
        'collected' => 0,
        'target' => $target,
        'daysLeft' => $daysLeft,
        'participants' => 0,
        'active' => true,
        'created_at' => date('Y-m-d H:i:s'),
        'endDate' => $endDate,
        'status' => 'En cours'
    ];

    $_SESSION['campaigns'][$nextId] = $newCampaign;
    return $newCampaign;
}

/**
 * Clôture une campagne
 */
function close_campaign_by_id(int $id): bool {
    if (!isset($_SESSION['campaigns'][$id])) {
        return false;
    }
    
    $_SESSION['campaigns'][$id]['active'] = false;
    $_SESSION['campaigns'][$id]['status'] = 'Clôturé';
    $_SESSION['campaigns'][$id]['daysLeft'] = 0;
    return true;
}

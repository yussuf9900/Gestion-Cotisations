<?php
// Modèle Paiement - Historique des activités de cotisations en Session

/**
 * Récupère le journal d'activité global
 */
function get_all_activities(): array {
    return $_SESSION['activities'] ?? [];
}

/**
 * Ajoute une activité au début de l'historique
 */
function add_activity(array $activity): void {
    $activities = get_all_activities();
    $nextId = empty($activities) ? 1 : max(array_column($activities, 'id')) + 1;
    
    $activity['id'] = $nextId;
    $activity['time'] = 'À l\'instant';
    $activity['badge'] = 'Ventilé';
    $activity['color'] = 'emerald';
    
    array_unshift($_SESSION['activities'], $activity);
}

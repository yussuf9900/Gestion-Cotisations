<?php
// Contrôleur Coach Procédural

require_once ROOT_PATH . '/app/models/apprenant.php';
require_once ROOT_PATH . '/app/models/campagne.php';
require_once ROOT_PATH . '/app/models/paiement.php';

/**
 * Charge l'espace d'audit en lecture seule du coach
 */
function coach_dashboard(): void {
    check_role('coach');

    $students = get_all_students();
    $campaigns = get_all_campaigns();
    $activities = get_all_activities();
    
    $caisse = $_SESSION['caisse'] ?? 0;
    $retards = $_SESSION['retards'] ?? 0;
    $user = $_SESSION['user'];

    // Calculer les indicateurs de recouvrement
    $totalAttendu = $caisse + $retards;
    $tauxRecouvrement = ($totalAttendu > 0) ? round(($caisse / $totalAttendu) * 100, 1) : 100;
    $tauxRetard = 100 - $tauxRecouvrement;

    render_view('coach/dashboard', [
        'students' => $students,
        'campaigns' => $campaigns,
        'activities' => $activities,
        'caisse' => $caisse,
        'retards' => $retards,
        'tauxRecouvrement' => $tauxRecouvrement,
        'tauxRetard' => $tauxRetard,
        'user' => $user
    ], 'layout');
}

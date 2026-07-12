<?php
// Contrôleur Gérant Procédural

require_once 'model/apprenant.php';
require_once 'model/campagne.php';
require_once 'service/ventilation.php';

/**
 * Charge l'ensemble du tableau de bord gérant
 */
function gerant_dashboard(): void {
    check_role('gerant');

    $students = get_all_students();
    $campaigns = get_all_campaigns();
    $activities = get_all_activities();
    $caisse = $_SESSION['caisse'] ?? 0;
    $retards = $_SESSION['retards'] ?? 0;
    $user = $_SESSION['user'];

    render_view('gerant/dashboard', [
        'students' => $students,
        'campaigns' => $campaigns,
        'activities' => $activities,
        'caisse' => $caisse,
        'retards' => $retards,
        'user' => $user
    ], 'layout');
}

/**
 * Crée un nouvel apprenant
 */
function gerant_create_student(): void {
    check_role('gerant');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $matricule = trim($_POST['matricule'] ?? '');
        $class = $_POST['class'] ?? '';

        if (!empty($name) && !empty($matricule)) {
            create_student([
                'name' => $name,
                'matricule' => $matricule,
                'class' => $class
            ]);
        }
    }
    redirect('index.php?controller=gerant&action=dashboard&tab=students');
}

/**
 * Supprime un apprenant
 */
function gerant_delete_student(): void {
    check_role('gerant');

    $id = intval($_GET['id'] ?? 0);
    if ($id > 0) {
        delete_student_by_id($id);
    }
    redirect('index.php?controller=gerant&action=dashboard&tab=students');
}

/**
 * Crée une cotisation ponctuelle ou de solidarité
 */
function gerant_create_campaign(): void {
    check_role('gerant');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $type = $_POST['type'] ?? '';
        $target = intval($_POST['target'] ?? 0);
        $deadline = $_POST['deadline'] ?? '';
        $desc = trim($_POST['desc'] ?? '');

        if (!empty($name) && !empty($type)) {
            create_campaign([
                'name' => $name,
                'type' => $type,
                'target' => $target,
                'deadline' => $deadline,
                'desc' => $desc
            ]);
        }
    }
    redirect('index.php?controller=gerant&action=dashboard&tab=campaigns');
}

/**
 * Enregistre ou simule un versement
 */
function gerant_create_payment(): void {
    check_role('gerant');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Détecter si la requête est en AJAX JSON
        $input = json_decode(file_get_contents('php://input'), true);
        
        $studentId = intval($input['student_id'] ?? $_POST['student_id'] ?? 0);
        $amount = intval($input['amount'] ?? $_POST['amount'] ?? 0);
        $date = $input['date'] ?? $_POST['date'] ?? date('Y-m-d');
        $mode = $input['mode'] ?? $_POST['mode'] ?? 'Espèces';
        $action = $input['action'] ?? $_POST['action'] ?? 'simulate';

        if ($studentId > 0 && $amount > 0) {
            
            if ($action === 'simulate') {
                // Simule la ventilation de paiement et renvoie du JSON
                $result = ventiler_paiement($studentId, $amount, false);
                header('Content-Type: application/json');
                echo json_encode($result);
                exit();
            } elseif ($action === 'confirm') {
                // Enregistre définitivement la ventilation
                $result = ventiler_paiement($studentId, $amount, true, $date, $mode);
                
                if (isset($input)) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true]);
                    exit();
                }
                redirect('index.php?controller=gerant&action=dashboard&tab=payments');
            }
        }
    }
    redirect('index.php?controller=gerant&action=dashboard&tab=payments');
}

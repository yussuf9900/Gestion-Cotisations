<?php
// Modèle Apprenant - Fonctions d'accès aux données apprenants en Session

/**
 * Récupère tous les apprenants
 */
function get_all_students(): array {
    return $_SESSION['students'] ?? [];
}

/**
 * Récupère un apprenant par son ID
 */
function get_student_by_id(int $id): ?array {
    $students = get_all_students();
    return $students[$id] ?? null;
}

/**
 * Récupère un apprenant par son matricule
 */
function get_student_by_matricule(string $matricule): ?array {
    $students = get_all_students();
    foreach ($students as $student) {
        if ($student['matricule'] === $matricule) {
            return $student;
        }
    }
    return null;
}

/**
 * Crée un nouvel apprenant dans la session
 */
function create_student(array $data): array {
    $students = get_all_students();
    
    // Trouver le prochain ID
    $nextId = empty($students) ? 1 : max(array_keys($students)) + 1;
    
    // Initialiser 40 semaines de cotisations
    // Par défaut, l'apprenant rejoint avec un retard de 3 semaines (semaines 28, 29, 30 à 5000 CFA la semaine)
    $weeks = [];
    for ($w = 1; $w <= 40; $w++) {
        if ($w < 28) {
            $weeks[$w] = 'paid';
        } else {
            $weeks[$w] = 'unpaid';
        }
    }

    $newStudent = [
        'id' => $nextId,
        'name' => htmlspecialchars($data['name']),
        'matricule' => htmlspecialchars($data['matricule']),
        'class' => htmlspecialchars($data['class']),
        'paid' => 135000, // 27 semaines payées x 5000 CFA
        'due' => 15000,   // 3 semaines de retard en cours (28, 29, 30) x 5000 CFA
        'status' => 'En retard',
        'weeks' => $weeks
    ];

    $_SESSION['students'][$nextId] = $newStudent;

    // Enregistrer le compte de connexion associé de l'élève
    $passwordText = !empty($data['password']) ? $data['password'] : 'apprenant123';
    $_SESSION['users'][$newStudent['matricule']] = [
        'name' => $newStudent['name'],
        'matricule' => $newStudent['matricule'],
        'role' => 'apprenant',
        'password' => password_hash($passwordText, PASSWORD_DEFAULT)
    ];

    // Recalculer le total des retards cumulés dans la session
    recalculer_bilan_global();

    return $newStudent;
}

/**
 * Met à jour un apprenant dans la session
 */
function update_student(int $id, array $data): bool {
    if (!isset($_SESSION['students'][$id])) {
        return false;
    }
    $_SESSION['students'][$id] = array_merge($_SESSION['students'][$id], $data);
    recalculer_bilan_global();
    return true;
}

/**
 * Supprime un apprenant de la session
 */
function delete_student_by_id(int $id): bool {
    if (!isset($_SESSION['students'][$id])) {
        return false;
    }
    
    $student = $_SESSION['students'][$id];
    $matricule = $student['matricule'];
    
    unset($_SESSION['students'][$id]);
    
    // Supprimer aussi le compte de connexion associé
    if (isset($_SESSION['users'][$matricule])) {
        unset($_SESSION['users'][$matricule]);
    }
    
    recalculer_bilan_global();
    return true;
}

/**
 * Recalcule la caisse globale et les retards cumulés
 */
function recalculer_bilan_global(): void {
    $students = get_all_students();
    
    $totalCaisse = 0;
    $totalRetards = 0;
    
    foreach ($students as $s) {
        $totalCaisse += $s['paid'];
        $totalRetards += $s['due'];
    }
    
    $_SESSION['caisse'] = $totalCaisse;
    $_SESSION['retards'] = $totalRetards;
}

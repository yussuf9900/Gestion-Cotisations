<?php
// Contrôleur Authentification Procédural

/**
 * Gère la connexion de l'utilisateur
 */
function auth_login(): void {
    // Si déjà connecté, redirection automatique vers son espace
    if (isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
        redirect('index.php?controller=' . $user['role'] . '&action=dashboard');
    }

    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $identifier = trim($_POST['identifier'] ?? '');
        $password = $_POST['password'] ?? '';
        $selectedRole = $_POST['role'] ?? '';

        $users = $_SESSION['users'] ?? [];

        if (isset($users[$identifier])) {
            $user = $users[$identifier];
            
            // Vérifier le hash du mot de passe
            if (password_verify($password, $user['password'])) {
                
                // Vérifier si le rôle correspond à la sélection indicative
                if (!empty($selectedRole) && $user['role'] !== $selectedRole) {
                    $error = "Identifiants corrects, mais le rôle spécifié ne correspond pas à ce compte.";
                } else {
                    // Connexion et sauvegarde en session
                    $_SESSION['user'] = [
                        'name' => $user['name'],
                        'matricule' => $user['matricule'],
                        'role' => $user['role']
                    ];
                    
                    redirect('index.php?controller=' . $user['role'] . '&action=dashboard');
                }
            } else {
                $error = "Mot de passe incorrect.";
            }
        } else {
            $error = "Aucun compte trouvé pour cet identifiant.";
        }
    }

    // Affiche le formulaire (pas de layout pour la page login)
    render_view('login', ['error' => $error], '');
}

/**
 * Gère la déconnexion
 */
function auth_logout(): void {
    if (isset($_SESSION['user'])) {
        unset($_SESSION['user']);
    }
    redirect('index.php?controller=auth&action=login');
}

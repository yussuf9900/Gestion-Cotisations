<?php
// Front Controller Procédural Unique - CotiPro

// Démarre la session de manière sécurisée
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

// Initialise le jeu d'essais en session si ce n'est pas déjà fait
require_once 'model/init_session.php';
init_session_data();

// --- Fonctions Globales d'Aide (Helpers) ---

/**
 * Rendu d'une vue dans le layout principal
 */
function render_view(string $viewPath, array $data = [], string $layout = 'layout'): void {
    extract($data);
    
    ob_start();
    $viewFile = 'view/' . $viewPath . '.php';
    if (file_exists($viewFile)) {
        include $viewFile;
    } else {
        echo "Erreur : La vue '{$viewPath}' n'existe pas.";
    }
    $content = ob_get_clean();

    if (!empty($layout)) {
        $layoutFile = 'view/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            include $layoutFile;
        } else {
            echo $content;
        }
    } else {
        echo $content;
    }
}

/**
 * Redirection HTTP simplifiée
 */
function redirect(string $path): void {
    header("Location: " . $path);
    exit();
}

/**
 * Contrôle d'accès par rôle
 */
function check_role(string $requiredRole): void {
    if (!isset($_SESSION['user'])) {
        redirect('index.php?controller=auth&action=login');
    }
    
    if ($_SESSION['user']['role'] !== $requiredRole) {
        // Redirection forcée vers son espace attitré
        redirect('index.php?controller=' . $_SESSION['user']['role'] . '&action=dashboard');
    }
}

// --- Système de Routage Procédural ---

$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? 'login';

// Nettoyer les paramètres de routage pour éviter les failles LFI
$controller = str_replace(['/', '\\', '.'], '', $controller);
$action = str_replace(['/', '\\', '.'], '', $action);

$controllerFile = 'controller/' . $controller . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    $functionName = $controller . '_' . $action;
    
    if (function_exists($functionName)) {
        // Exécute la fonction du contrôleur (ex: auth_login(), gerant_dashboard(), etc.)
        $functionName();
    } else {
        header("HTTP/1.0 404 Not Found");
        render_404("L'action '{$action}' demandée n'existe pas dans le contrôleur '{$controller}'.");
    }
} else {
    header("HTTP/1.0 404 Not Found");
    render_404("Le contrôleur '{$controller}' n'existe pas dans l'application.");
}

/**
 * Rendu d'une page 404 élégante
 */
function render_404(string $message): void {
    echo "<!DOCTYPE html>
    <html lang='fr'>
    <head>
        <meta charset='UTF-8'>
        <title>Page non trouvée - CotiPro</title>
        <script src='https://cdn.tailwindcss.com'></script>
    </head>
    <body class='bg-slate-900 text-white h-screen flex flex-col justify-center items-center font-sans p-6'>
        <h1 class='text-9xl font-extrabold text-emerald-500'>404</h1>
        <p class='text-2xl mt-4 font-semibold'>Oups ! Cette page n'existe pas.</p>
        <p class='text-slate-400 mt-2 text-sm text-center max-w-md'>{$message}</p>
        <a href='index.php?controller=auth&action=login' class='mt-6 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition-all shadow-lg'>Retour à la connexion</a>
    </body>
    </html>";
    exit();
}

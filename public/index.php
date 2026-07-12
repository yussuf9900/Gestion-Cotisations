<?php
// Front Controller Procédural Unique - CotiPro (public/index.php)

// Démarre la session de manière sécurisée
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

// Définir la constante du répertoire racine du projet
define('ROOT_PATH', dirname(__DIR__));

// Résoudre le sous-dossier de base pour les URLs propres (ex: /Tontine)
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$baseDir = dirname($scriptName); // /Tontine/public ou /public
$projectRoot = str_replace('/public', '', $baseDir); // /Tontine
$projectRootClean = ($projectRoot === '/' || $projectRoot === '\\' ? '' : $projectRoot);
define('BASE_URL', $projectRootClean);

// Charger les données de session initiales
require_once ROOT_PATH . '/app/core/init_session.php';
init_session_data();

// --- Fonctions Globales d'Aide (Helpers) ---

/**
 * Rendu d'une vue dans le layout principal
 */
function render_view(string $viewPath, array $data = [], string $layout = 'layout'): void {
    extract($data);
    
    ob_start();
    $viewFile = ROOT_PATH . '/app/views/' . $viewPath . '.php';
    if (file_exists($viewFile)) {
        include $viewFile;
    } else {
        echo "Erreur : La vue '{$viewPath}' n'existe pas.";
    }
    $content = ob_get_clean();

    if (!empty($layout)) {
        $layoutFile = ROOT_PATH . '/app/views/' . $layout . '.php';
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
 * Redirection HTTP simplifiée pour URLs propres
 */
function redirect(string $path): void {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    // Extraire le sous-dossier de base
    $baseDir = dirname($scriptName); // Ex: /Tontine/public
    $projectRoot = str_replace('/public', '', $baseDir);
    
    $url = ($projectRoot === '/' || $projectRoot === '\\' ? '' : $projectRoot) . '/' . ltrim($path, '/');
    header("Location: " . $url);
    exit();
}

/**
 * Contrôle d'accès par rôle
 */
function check_role(string $requiredRole): void {
    if (!isset($_SESSION['user'])) {
        redirect('login');
    }
    
    if ($_SESSION['user']['role'] !== $requiredRole) {
        // Redirection forcée
        redirect($_SESSION['user']['role'] . '/dashboard');
    }
}

// --- Système de Routage d'URLs Propres ---

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';

// Nettoyer le chemin de base (ex: /Tontine/public/ pour en extraire la route relative)
$baseDir = dirname($scriptName); // /Tontine/public
$projectRoot = str_replace('/public', '', $baseDir); // /Tontine

if ($projectRoot !== '/' && strpos($requestUri, $projectRoot) === 0) {
    $path = substr($requestUri, strlen($projectRoot));
} else {
    $path = $requestUri;
}

// Retirer la query string (?tab=students, etc.)
$path = parse_url($path, PHP_URL_PATH);
$path = trim($path, '/');

// Routage procédural propre
$controller = 'auth';
$action = 'login';

if ($path === '' || $path === 'login') {
    $controller = 'auth';
    $action = 'login';
} elseif ($path === 'logout') {
    $controller = 'auth';
    $action = 'logout';
} else {
    $parts = explode('/', $path);
    $acteur = $parts[0] ?? '';
    $ressource = $parts[1] ?? '';
    $actionPart = $parts[2] ?? '';

    if ($acteur === 'gerant') {
        $controller = 'gerant';
        if ($ressource === 'dashboard') {
            $action = 'dashboard';
        } elseif ($ressource === 'paiements' && $actionPart === 'create') {
            $action = 'create_payment';
        } elseif ($ressource === 'campagnes' && $actionPart === 'create') {
            $action = 'create_campaign';
        } elseif ($ressource === 'apprenants') {
            if ($actionPart === 'create') {
                $action = 'create_student';
            } elseif ($actionPart === 'delete') {
                $action = 'delete_student';
            } else {
                $_GET['tab'] = 'students';
                $action = 'dashboard';
            }
        } else {
            $controller = null; // 404
        }
    } elseif ($acteur === 'apprenant' && $ressource === 'dashboard') {
        $controller = 'apprenant';
        $action = 'dashboard';
    } elseif ($acteur === 'coach' && $ressource === 'dashboard') {
        $controller = 'coach';
        $action = 'dashboard';
    } else {
        $controller = null; // 404
    }
}

if ($controller !== null) {
    $controllerFile = ROOT_PATH . '/app/controllers/' . $controller . '.php';

    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        
        $functionName = $controller . '_' . $action;
        
        if (function_exists($functionName)) {
            $functionName();
        } else {
            header("HTTP/1.0 404 Not Found");
            render_404("L'action '{$action}' demandée n'existe pas dans le contrôleur '{$controller}'.");
        }
    } else {
        header("HTTP/1.0 404 Not Found");
        render_404("Le contrôleur '{$controller}' n'existe pas dans l'application.");
    }
} else {
    header("HTTP/1.0 404 Not Found");
    render_404("Route '{$path}' non reconnue dans le système de cotisations.");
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
        <a href='../login' class='mt-6 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition-all shadow-lg'>Retour à la connexion</a>
    </body>
    </html>";
    exit();
}

<?php
// Configuration de base
session_start();
define('ROOT_PATH', dirname(__DIR__));
define('BASE_URL', 'http://localhost/gestion_loyer'); // A adapter

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_loyer');
define('DB_USER', 'root');
define('DB_PASS', '70446100');

// Autoloader pour les classes
spl_autoload_register(function ($class_name) {
    $file = ROOT_PATH . '/classes/' . $class_name . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Fonctions utilitaires
function redirect($url)
{
    header("Location: $url");
    exit();
}

function sanitize_input($data)
{
    return htmlspecialchars(strip_tags(trim($data)));
}
function flash_message($message, $type = 'success')
{
    $_SESSION['flash_message'] = ['message' => $message, 'type' => $type];
}
function get_flash_message()
{
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

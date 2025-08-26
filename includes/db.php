<?php
require_once __DIR__ . '/config.php';

// Fonctions spécifiques à la base de données

function get_locataire_by_id($id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM locataires WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function get_proprietaire_by_id($id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM proprietaires WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function get_admin_by_id($id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM administrateurs WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Autres fonctions utilitaires pour la base de données...
function get_user_by_email($email, $user_type)
{
    global $pdo;
    $table = '';
    switch ($user_type) {
        case 'locataire':
            $table = 'locataires';
            break;
        case 'proprietaire':
            $table = 'proprietaires';
            break;
        case 'admin':
            $table = 'administrateurs';
            break;
        default:
            return null;
    }

    $stmt = $pdo->prepare("SELECT * FROM $table WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    return $stmt->fetch();
}
function get_all_locataires()
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM locataires");
    return $stmt->fetchAll();
}
function get_all_proprietaires()
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM proprietaires");
    return $stmt->fetchAll();
}
function get_all_admins()
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM administrateurs");
    return $stmt->fetchAll();
}
function est_connecte()
{
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']);
}
function get_current_user_type()
{
    return $_SESSION['user_type'] ?? null;
}
function get_current_user_email()
{
    return $_SESSION['user_email'] ?? null;
}

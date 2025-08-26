<?php
require_once __DIR__ . '/config.php';

/*function est_connecte()
{
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']);
}*/

function authentifier_utilisateur($email, $password, $user_type)
{
    global $pdo;

    $table = '';
    $id_field = 'id';
    $email_field = 'email';
    $password_field = 'password_hash';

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
            return false;
    }

    try {
        $stmt = $pdo->prepare("SELECT $id_field, $password_field FROM $table WHERE $email_field = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && $password === $user[$password_field]) {
            $_SESSION['user_id'] = $user[$id_field];
            $_SESSION['user_type'] = $user_type;
            $_SESSION['user_email'] = $email;

            // Enregistrer dans les logs
            $log_stmt = $pdo->prepare("INSERT INTO logs (user_id, user_type, action, ip_address) VALUES (?, ?, ?, ?)");
            $log_stmt->execute([
                $user[$id_field],
                $user_type,
                "Connexion réussie",
                $_SERVER['REMOTE_ADDR']
            ]);

            return true;
        }

        // Enregistrer les tentatives échouées
        $log_stmt = $pdo->prepare("INSERT INTO logs (user_type, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $log_stmt->execute([
            $user_type,
            "Tentative de connexion échouée",
            "Email: $email",
            $_SERVER['REMOTE_ADDR']
        ]);

        return false;
    } catch (PDOException $e) {
        error_log("Erreur d'authentification: " . $e->getMessage());
        return false;
    }
}

function deconnecter_utilisateur()
{
    // Enregistrer la déconnexion dans les logs
    if (isset($_SESSION['user_id']) && isset($_SESSION['user_type'])) {
        global $pdo;
        $log_stmt = $pdo->prepare("INSERT INTO logs (user_id, user_type, action, ip_address) VALUES (?, ?, ?, ?)");
        $log_stmt->execute([
            $_SESSION['user_id'],
            $_SESSION['user_type'],
            "Déconnexion",
            $_SERVER['REMOTE_ADDR']
        ]);
    }

    session_unset();
    session_destroy();
}

function redirect_by_user_type()
{
    if (est_connecte()) {
        $user_type = $_SESSION['user_type'];
        header("Location: /pages/$user_type/dashboard.php");
        exit();
    }
}

function get_current_user_id()
{
    return $_SESSION['user_id'] ?? null;
}

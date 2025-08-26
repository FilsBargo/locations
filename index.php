<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if (est_connecte()) {
    $user_type = $_SESSION['user_type'];
    header("Location: /pages/$user_type/dashboard.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}

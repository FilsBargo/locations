<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

deconnecter_utilisateur();
header("Location: login.php");
exit();

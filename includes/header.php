<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système de Gestion des Loyers</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link href="/assets/css/style.css" rel="stylesheet">
</head>

<body>
    <!--<?php if (est_connecte()): ?>-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Gestion Loyers</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/<?= $_SESSION['user_type'] ?>/dashboard.php">Tableau de
                            bord</a>
                    </li>
                    <?php if ($_SESSION['user_type'] === 'locataire'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/pages/locataire/paiements.php">Mes paiements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/pages/locataire/recus.php">Mes reçus</a>
                        </li>
                    <?php elseif ($_SESSION['user_type'] === 'proprietaire'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/pages/proprietaire/locataires.php">Locataires</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/pages/proprietaire/rapports.php">Rapports</a>
                        </li>
                    <?php elseif ($_SESSION['user_type'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/pages/admin/utilisateurs.php">Utilisateurs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/pages/admin/parametres.php">Paramètres</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['user_email']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/pages/<?= $_SESSION['user_type'] ?>/profil.php">Mon
                                    profil</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="/logout.php">Déconnexion</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
<?php endif; ?>

<main class="container py-4">
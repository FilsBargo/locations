<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';

if (!est_connecte() || $_SESSION['user_type'] !== 'admin') {
    header("Location: /login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$admin = new Admin(get_admin_by_id($admin_id));

// Statistiques
global $pdo;
$stats = [
    'locataires' => $pdo->query("SELECT COUNT(*) FROM locataires")->fetchColumn(),
    'proprietaires' => $pdo->query("SELECT COUNT(*) FROM proprietaires")->fetchColumn(),
    'paiements' => $pdo->query("SELECT COUNT(*) FROM paiements")->fetchColumn(),
    'immeubles' => $pdo->query("SELECT COUNT(*) FROM immeubles")->fetchColumn()
];

include_once __DIR__ . '/../../includes/header.php';
?>

<div class="container">
    <h1 class="my-4">Tableau de Bord Administrateur</h1>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Locataires</h5>
                    <p class="card-text fs-2"><?= $stats['locataires'] ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Propriétaires</h5>
                    <p class="card-text fs-2"><?= $stats['proprietaires'] ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Paiements</h5>
                    <p class="card-text fs-2"><?= $stats['paiements'] ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Immeubles</h5>
                    <p class="card-text fs-2"><?= $stats['immeubles'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Actions Rapides</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="utilisateurs.php?type=locataire" class="btn btn-outline-primary">Gérer les
                            locataires</a>
                        <a href="utilisateurs.php?type=proprietaire" class="btn btn-outline-primary">Gérer les
                            propriétaires</a>
                        <a href="parametres.php" class="btn btn-outline-secondary">Paramètres du système</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Activité Récente</h5>
                </div>
                <div class="card-body">
                    <?php
                    $logs = $pdo->query("SELECT * FROM logs ORDER BY created_at DESC LIMIT 5")->fetchAll();
                    if (empty($logs)): ?>
                        <p>Aucune activité récente</p>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($logs as $log): ?>
                                <li class="list-group-item">
                                    <small
                                        class="text-muted"><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></small><br>
                                    <?= htmlspecialchars($log['action']) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';

if (!est_connecte() || $_SESSION['user_type'] !== 'proprietaire') {
    header("Location: /login.php");
    exit();
}

$proprietaire_id = $_SESSION['user_id'];
$proprietaire = new Proprietaire(get_proprietaire_by_id($proprietaire_id));

// Statistiques
global $pdo;
$stmt = $pdo->prepare("SELECT COUNT(*) as total_locataires, 
                      SUM(a.loyer_mensuel) as revenu_mensuel,
                      (SELECT COUNT(*) FROM retards r 
                       JOIN locations l ON r.location_id = l.id 
                       JOIN appartements a ON l.appartement_id = a.id 
                       JOIN immeubles i ON a.immeuble_id = i.id 
                       WHERE i.proprietaire_id = ? AND r.regle = FALSE) as locataires_en_retard
                      FROM locations loc
                      JOIN appartements a ON loc.appartement_id = a.id
                      JOIN immeubles i ON a.immeuble_id = i.id
                      WHERE i.proprietaire_id = ? AND loc.actif = TRUE");
$stmt->execute([$proprietaire_id, $proprietaire_id]);
$stats = $stmt->fetch();

include_once __DIR__ . '/../../includes/header.php';
?>

<div class="container">
    <h1 class="my-4">Tableau de Bord Propriétaire</h1>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Locataires</h5>
                    <p class="card-text fs-2"><?= $stats['total_locataires'] ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Revenu Mensuel</h5>
                    <p class="card-text fs-2"><?= number_format($stats['revenu_mensuel'], 2) ?> €</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Retards</h5>
                    <p class="card-text fs-2"><?= $stats['locataires_en_retard'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5>Mes Immeubles</h5>
                <a href="locataires.php" class="btn btn-sm btn-outline-primary">Voir tous les locataires</a>
            </div>
        </div>
        <div class="card-body">
            <?php if (empty($proprietaire->getImmeubles())): ?>
            <p>Vous n'avez aucun immeuble enregistré.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Adresse</th>
                            <th>Étages</th>
                            <th>Appartements</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proprietaire->getImmeubles() as $immeuble): ?>
                        <tr>
                            <td><?= htmlspecialchars($immeuble['nom']) ?></td>
                            <td><?= htmlspecialchars($immeuble['adresse']) ?></td>
                            <td><?= $immeuble['nombre_etages'] ?></td>
                            <td>
                                <?php 
                                        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appartements WHERE immeuble_id = ?");
                                        $stmt->execute([$immeuble['id']]);
                                        echo $stmt->fetchColumn();
                                        ?>
                            </td>
                            <td>
                                <a href="immeuble.php?id=<?= $immeuble['id'] ?>"
                                    class="btn btn-sm btn-outline-secondary">Détails</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
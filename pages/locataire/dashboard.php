<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';

if (!est_connecte() || $_SESSION['user_type'] !== 'locataire') {
    header("Location: /login.php");
    exit();
}

$locataire_id = $_SESSION['user_id'];
$locataire = new Locataire(get_locataire_by_id($locataire_id));

// Récupérer les informations de paiement
global $pdo;
$stmt = $pdo->prepare("SELECT p.* FROM paiements p 
                      JOIN locations l ON p.location_id = l.id 
                      WHERE l.locataire_id = ? 
                      ORDER BY p.date_paiement DESC 
                      LIMIT 5");
$stmt->execute([$locataire_id]);
$paiements = $stmt->fetchAll();

// Récupérer le prochain loyer à payer
$stmt = $pdo->prepare("SELECT l.loyer_mensuel, l.charges_mensuelles 
                      FROM locations l 
                      WHERE l.locataire_id = ? AND l.actif = TRUE");
$stmt->execute([$locataire_id]);
$location = $stmt->fetch();

include_once __DIR__ . '/../../includes/header.php';
?>

<div class="container">
    <h1 class="my-4">Tableau de Bord</h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Mon Loyer</h5>
                </div>
                <div class="card-body">
                    <p class="fs-4">
                        <?= number_format($location['loyer_mensuel'] + $location['charges_mensuelles'], 2) ?> €</p>
                    <p>Prochaine échéance: <?= date('d/m/Y', strtotime('first day of next month')) ?></p>
                    <a href="paiement.php" class="btn btn-primary">Effectuer un paiement</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Derniers Paiements</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($paiements)): ?>
                    <p>Aucun paiement enregistré</p>
                    <?php else: ?>
                    <ul class="list-group">
                        <?php foreach ($paiements as $paiement): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                <?= date('d/m/Y', strtotime($paiement['date_paiement'])) ?> -
                                <?= $paiement['mois_couvert'] ?>
                            </span>
                            <span class="badge bg-success rounded-pill"><?= $paiement['montant'] ?> €</span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="paiements.php" class="btn btn-link mt-2">Voir tout</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
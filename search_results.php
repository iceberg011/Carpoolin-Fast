<?php
include '../config.php';

function getPromotionsReductions($userId) {
    $db = config::getConnexion();
    $req = $db->prepare("
        SELECT p.*, o.description, o.nbre_point 
        FROM promotion p 
        JOIN offre o ON p.idOffre = o.id_offre 
        WHERE p.idUser = :userId AND o.description LIKE '%réduction%'
    ");
    $req->execute(['userId' => $userId]);
    return $req->fetchAll();
}

$userId = $_GET['id'] ?? 0;
$reductions = getPromotionsReductions($userId);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mes Réductions</title>
  <link rel="stylesheet" href="assets/css/uikit.min.css">
  <link rel="stylesheet" href="assets/css/all.min.css">
  <style>
    .discount-card {
      border-left: 4px solid #1e87f0;
    }
    .discount-value {
      font-size: 2rem;
      color: #1e87f0;
    }
  </style>
</head>
<body>
  <div class="uk-container uk-margin-top">
    <h1 class="uk-heading-divider">Mes Réductions</h1>
    
    <?php if (count($reductions) > 0): ?>
      <div class="uk-grid-medium uk-child-width-1-1" uk-grid>
        <?php foreach ($reductions as $reduction): ?>
          <div>
            <div class="uk-card uk-card-default uk-card-body discount-card">
              <div class="uk-grid-small" uk-grid>
                <div class="uk-width-expand">
                  <h3 class="uk-card-title"><?= $reduction['description'] ?></h3>
                  <p>Valide jusqu'au <?= date('d/m/Y', strtotime($reduction['dateFIN'])) ?></p>
                  <p>Code: <strong>PROMO<?= $reduction['idPromo'] ?></strong></p>
                </div>
                <div class="uk-width-auto">
                  <div class="discount-value">-<?= rand(10, 30) ?>%</div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      
      <div class="uk-margin-top">
        <h3>Comment utiliser vos réductions ?</h3>
        <p>Lors du paiement, entrez le code promotionnel pour bénéficier de la réduction.</p>
      </div>
    <?php else: ?>
      <div class="uk-alert-warning" uk-alert>
        <p>Vous n'avez aucune réduction active. <a href="promotion-user.php">Découvrez nos offres</a></p>
      </div>
    <?php endif; ?>
  </div>

  <script src="assets/js/uikit.min.js"></script>
  <script src="assets/js/uikit-icons.min.js"></script>
</body>
</html>
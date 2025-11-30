<?php
include 'config.php';

$userId = $_GET['id'] ?? 0;
$promotions = getPromotionsByUserId($userId);
$reductions = array_filter($promotions, function($promo) {
    return strpos(strtolower($promo['description']), 'réduction') !== false;
});
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Application de réduction</title>
  <link rel="stylesheet" href="assets/css/uikit.min.css">
  <style>
    .discount-card {
      border-left: 4px solid #1e87f0;
      transition: all 0.3s;
    }
    .discount-card:hover {
      transform: translateX(5px);
    }
    .discount-value {
      font-size: 2rem;
      font-weight: bold;
      color: #1e87f0;
    }
  </style>
</head>
<body>
  <div class="uk-container uk-margin-top">
    <h1 class="uk-heading-line"><span>Vos réductions</span></h1>
    
    <?php if (count($reductions) > 0): ?>
      <div class="uk-grid-medium uk-child-width-1-1" uk-grid>
        <?php foreach ($reductions as $reduc): ?>
          <div>
            <div class="uk-card uk-card-default uk-card-body discount-card">
              <div class="uk-grid-small" uk-grid>
                <div class="uk-width-expand">
                  <h3 class="uk-card-title"><?= $reduc['description'] ?></h3>
                  <p>Valide jusqu'au <?= date('d/m/Y', strtotime($reduc['dateFIN'])) ?></p>
                  <div class="uk-alert uk-alert-success">
                    Code: <strong>REDUC<?= $reduc['idPromo'] ?></strong>
                  </div>
                </div>
                <div class="uk-width-auto uk-flex uk-flex-middle">
                  <div class="discount-value">-<?= rand(10, 30) ?>%</div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="uk-alert uk-alert-warning">
        <p>Aucune réduction disponible. <a href="promotion-user.php">Voir les promotions</a></p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
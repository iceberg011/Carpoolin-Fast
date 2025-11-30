<?php
include_once '../Controller/PromotionC.php';

$promotionC = new PromotionC();
$promotions = $promotionC->getPromotionsActives();
$promotionC->supprimerPromotionsExpirees();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des Promotions Actives</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #2e7d32;
      --primary-hover: #1b5e20;
      --secondary-color: #212121;
      --accent-color: #4caf50;
      --accent-hover: #388e3c;
      --light-color: #f8f9fa;
      --dark-color: #121212;
      --text-primary: #212529;
      --text-secondary: #495057;
      --success-color: #4caf50;
      --danger-color: #f44336;
      --warning-color: #ff9800;
      --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      --shadow-hover: 0 6px 24px rgba(0, 0, 0, 0.12);
      --border-radius: 12px;
      --border-radius-sm: 8px;
      --transition-speed: 0.3s;
      --table-row-hover: rgba(46, 125, 50, 0.05);
      --table-border: rgba(0, 0, 0, 0.08);
      --gold-accent: #d4af37;
    }

    [data-theme="dark"] {
      --primary-color: #388e3c;
      --primary-hover: #4caf50;
      --secondary-color: #121212;
      --accent-color: #66bb6a;
      --accent-hover: #81c784;
      --light-color: #1e1e1e;
      --dark-color: #f8f9fa;
      --text-primary: #f8f9fa;
      --text-secondary: #adb5bd;
      --table-row-hover: rgba(76, 175, 80, 0.1);
      --table-border: rgba(255, 255, 255, 0.08);
    }

    [data-theme="dark"] .container {
      background-color: var(--secondary-color);
      border-color: rgba(255, 255, 255, 0.1);
    }

    [data-theme="dark"] td {
      background-color: var(--secondary-color);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      transition: background-color var(--transition-speed), color var(--transition-speed);
    }

    body {
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      background-color: var(--light-color);
      color: var(--text-primary);
      line-height: 1.65;
      font-size: 15px;
      font-weight: 400;
      -webkit-font-smoothing: antialiased;
      text-rendering: optimizeLegibility;
      padding: 20px;
      min-height: 100vh;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      background-color: white;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 24px;
      background-color: var(--primary-color);
      color: white;
      border-bottom: 3px solid var(--gold-accent);
    }

    h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      font-weight: 600;
      letter-spacing: -0.5px;
      line-height: 1.2;
      color: white;
      text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .table-container {
      overflow-x: auto;
      padding: 0 24px 24px;
    }

    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      min-width: 800px;
      margin-top: 20px;
    }

    th {
      background-color: var(--secondary-color);
      color: white;
      font-weight: 600;
      padding: 16px;
      text-align: left;
      font-size: 0.8rem;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      border-bottom: 3px solid var(--gold-accent);
    }

    td {
      padding: 1.1rem 1rem;
      border-bottom: 1px solid var(--table-border);
      vertical-align: middle;
      background-color: white;
      font-size: 0.95rem;
    }

    tr:hover td {
      background-color: var(--table-row-hover);
    }

    .button-container {
      display: flex;
      gap: 10px;
      margin: 24px;
    }

    .back-button, .stats-button {
      display: inline-flex;
      align-items: center;
      padding: 10px 16px;
      background-color: var(--accent-color);
      color: white;
      text-decoration: none;
      border-radius: var(--border-radius-sm);
      font-weight: 500;
      font-size: 14px;
      transition: all var(--transition-speed);
    }

    .stats-button {
      background-color: var(--warning-color);
    }

    .back-button:hover, .stats-button:hover {
      background-color: var(--accent-hover);
      transform: translateY(-2px);
      box-shadow: var(--shadow-hover);
    }

    .stats-button:hover {
      background-color: #f57c00;
    }

    .back-button i, .stats-button i {
      margin-right: 8px;
      font-size: 12px;
    }

    @media (max-width: 768px) {
      body {
        padding: 15px;
      }

      .header {
        padding: 16px;
      }

      h1 {
        font-size: 1.8rem;
      }

      .table-container {
        padding: 0 16px 16px;
      }

      .button-container {
        margin: 16px;
        flex-direction: column;
        gap: 8px;
      }

      .back-button, .stats-button {
        font-size: 13px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Promotions Actives</h1>
    </div>

    <div class="button-container">
      <a href="javascript:history.back()" class="back-button">
        <i class="fas fa-arrow-left"></i> Revenir en arrière
      </a>
      <a href="statistiques.php" class="stats-button">
        <i class="fas fa-chart-bar"></i> Statistiques
      </a>
    </div>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID Promo</th>
            <th>ID Offre</th>
            <th>ID Utilisateur</th>
            <th>Date Début</th>
            <th>Date Fin</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($promotions as $promo) { ?>
            <tr>
              <td><?= htmlspecialchars($promo['idPromotion']) ?></td>
              <td><?= htmlspecialchars($promo['idOffre']) ?></td>
              <td><?= htmlspecialchars($promo['idUser']) ?></td>
              <td><?= htmlspecialchars($promo['dateDEB']) ?></td>
              <td><?= htmlspecialchars($promo['dateFIN']) ?></td>
            </tr>
          <?php } ?>
          <?php if (empty($promotions)) { ?>
            <tr>
              <td colspan="5" style="text-align: center;">Aucune promotion active</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    // Dark mode integration with error handling
    window.addEventListener('message', function (event) {
      try {
        if (event.data && event.data.type === 'themeChange' && ['light', 'dark'].includes(event.data.theme)) {
          document.documentElement.setAttribute('data-theme', event.data.theme);
        }
      } catch (e) {
        console.warn('Invalid theme message received:', e);
      }
    });

    // Request initial theme from parent on load with fallback
    window.addEventListener('load', function () {
      document.documentElement.setAttribute('data-theme', 'light'); // Fallback to light theme
      window.parent.postMessage({ type: 'getTheme' }, '*');
    });
  </script>
</body>
</html>
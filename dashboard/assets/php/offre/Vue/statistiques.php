<?php
include_once '../Controller/PromotionC.php';

$promotionC = new PromotionC();
$promotions = $promotionC->getPromotionsActives();
$promotionC->supprimerPromotionsExpirees();

// Calcul de l'utilisateur avec le plus de promotions
$userPromoCount = [];
foreach ($promotions as $promo) {
    $userId = $promo['idUser'];
    $userPromoCount[$userId] = ($userPromoCount[$userId] ?? 0) + 1;
}
$topUser = !empty($userPromoCount) ? array_search(max($userPromoCount), $userPromoCount) : null;
$topUserPromos = $topUser ? $userPromoCount[$topUser] : 0;

// Nombre total de promotions
$totalPromotions = count($promotions);

// Promotion la plus récente
$latestPromo = !empty($promotions) ? array_reduce($promotions, function($carry, $item) {
    return (!$carry || strtotime($item['dateDEB']) > strtotime($carry['dateDEB'])) ? $item : $carry;
}, null) : null;

// Nombre total d'utilisateurs (hypothèse : méthode getTotalUsers existe)
$totalUsers = $promotionC->getTotalUsers();
$usersWithPromos = count($userPromoCount);
$percentUsersWithPromos = $totalUsers > 0 ? round(($usersWithPromos / $totalUsers) * 100, 2) : 0;

// Moyenne des promotions par utilisateur
$avgPromosPerUser = $usersWithPromos > 0 ? round($totalPromotions / $usersWithPromos, 2) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Statistiques des Promotions</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      --chart-bg: rgba(46, 125, 50, 0.6);
      --chart-border: rgba(46, 125, 50, 1);
      --chart-secondary-bg: rgba(200, 200, 200, 0.6);
      --chart-secondary-border: rgba(200, 200, 200, 1);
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
      --chart-bg: rgba(76, 175, 80, 0.6);
      --chart-border: rgba(76, 175, 80, 1);
      --chart-secondary-bg: rgba(150, 150, 150, 0.6);
      --chart-secondary-border: rgba(150, 150, 150, 1);
    }

    [data-theme="dark"] .container {
      background-color: var(--secondary-color);
      border-color: rgba(255, 255, 255, 0.1);
    }

    [data-theme="dark"] .stat-card,
    [data-theme="dark"] .chart-container {
      background-color: var(--secondary-color);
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

    .stats-container {
      padding: 24px;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 40px;
    }

    .stat-card {
      background-color: var(--light-color);
      padding: 20px;
      border-radius: var(--border-radius-sm);
      box-shadow: var(--shadow);
      text-align: center;
      transition: all var(--transition-speed);
    }

    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-hover);
    }

    .stat-card h3 {
      font-size: 1.1rem;
      color: var(--text-secondary);
      margin-bottom: 10px;
      font-weight: 500;
    }

    .stat-card p {
      font-size: 1.8rem;
      color: var(--primary-color);
      font-weight: 600;
      margin: 0;
    }

    .chart-container {
      margin: 40px 0;
      padding: 20px;
      background-color: var(--light-color);
      border-radius: var(--border-radius-sm);
      box-shadow: var(--shadow);
    }

    canvas {
      max-width: 100%;
    }

    .table-container {
      overflow-x: auto;
      padding: 0 24px 24px;
    }

    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      min-width: 600px;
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

    .back-button {
      display: inline-flex;
      align-items: center;
      padding: 10px 16px;
      background-color: var(--accent-color);
      color: white;
      text-decoration: none;
      border-radius: var(--border-radius-sm);
      font-weight: 500;
      font-size: 14px;
      margin: 24px;
      transition: all var(--transition-speed);
    }

    .back-button:hover {
      background-color: var(--accent-hover);
      transform: translateY(-2px);
      box-shadow: var(--shadow-hover);
    }

    .back-button i {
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

      .stats-container {
        padding: 16px;
      }

      .table-container {
        padding: 0 16px 16px;
      }

      .back-button {
        margin: 16px;
        font-size: 13px;
      }

      .chart-container {
        padding: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Statistiques des Promotions</h1>
    </div>

    <a href="javascript:history.back()" class="back-button">
      <i class="fas fa-arrow-left"></i> Revenir en arrière
    </a>

    <div class="stats-container">
      <div class="stats-grid">
        <div class="stat-card">
          <h3>Utilisateur avec le plus de promotions</h3>
          <p><?php echo $topUser ? htmlspecialchars("ID: $topUser ($topUserPromos promos)") : 'Aucun'; ?></p>
        </div>
        <div class="stat-card">
          <h3>Total des promotions actives</h3>
          <p><?php echo htmlspecialchars($totalPromotions); ?></p>
        </div>
        <div class="stat-card">
          <h3>Promotion la plus récente</h3>
          <p><?php echo $latestPromo ? htmlspecialchars("ID: {$latestPromo['idPromotion']} ({$latestPromo['dateDEB']})") : 'Aucune'; ?></p>
        </div>
        <div class="stat-card">
          <h3>% Utilisateurs avec promotions</h3>
          <p><?php echo htmlspecialchars("$percentUsersWithPromos%"); ?></p>
        </div>
      </div>

      <div class="chart-container">
        <h2 style="font-size: 1.5rem; margin-bottom: 20px;">Nombre de promotions par utilisateur</h2>
        <canvas id="promosPerUserChart"></canvas>
      </div>

      <div class="chart-container">
        <h2 style="font-size: 1.5rem; margin-bottom: 20px;">Pourcentage d'utilisateurs avec promotions</h2>
        <canvas id="usersWithPromosChart"></canvas>
      </div>

      <h2 style="font-size: 1.5rem; margin-bottom: 20px;">Répartition des promotions par utilisateur</h2>
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>ID Utilisateur</th>
              <th>Nombre de Promotions</th>
              <th>Comparaison à la moyenne (<?php echo htmlspecialchars($avgPromosPerUser); ?>)</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($userPromoCount as $userId => $count) { ?>
              <tr>
                <td><?php echo htmlspecialchars($userId); ?></td>
                <td><?php echo htmlspecialchars($count); ?></td>
                <td>
                  <?php
                    $diff = $count - $avgPromosPerUser;
                    echo $diff > 0 ? '+' : '';
                    echo htmlspecialchars(round($diff, 2));
                  ?>
                </td>
              </tr>
            <?php } ?>
            <?php if (empty($userPromoCount)) { ?>
              <tr>
                <td colspan="3" style="text-align: center;">Aucune donnée disponible</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script>
    // Diagramme en barres : Nombre de promotions par utilisateur
    const promosPerUserCtx = document.getElementById('promosPerUserChart').getContext('2d');
    new Chart(promosPerUserCtx, {
      type: 'bar',
      data: {
        labels: [<?php echo implode(',', array_map('json_encode', array_keys($userPromoCount))); ?>],
        datasets: [{
          label: 'Nombre de promotions',
          data: [<?php echo implode(',', array_values($userPromoCount)); ?>],
          backgroundColor: getComputedStyle(document.documentElement).getPropertyValue('--chart-bg').trim(),
          borderColor: getComputedStyle(document.documentElement).getPropertyValue('--chart-border').trim(),
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Nombre de promotions'
            }
          },
          x: {
            title: {
              display: true,
              text: 'ID Utilisateur'
            }
          }
        },
        plugins: {
          legend: {
            display: false
          }
        }
      }
    });

    // Diagramme en donut : Pourcentage d'utilisateurs avec promotions
    const usersWithPromosCtx = document.getElementById('usersWithPromosChart').getContext('2d');
    new Chart(usersWithPromosCtx, {
      type: 'doughnut',
      data: {
        labels: ['Utilisateurs avec promotions', 'Utilisateurs sans promotions'],
        datasets: [{
          data: [<?php echo $usersWithPromos; ?>, <?php echo $totalUsers - $usersWithPromos; ?>],
          backgroundColor: [
            getComputedStyle(document.documentElement).getPropertyValue('--chart-bg').trim(),
            getComputedStyle(document.documentElement).getPropertyValue('--chart-secondary-bg').trim()
          ],
          borderColor: [
            getComputedStyle(document.documentElement).getPropertyValue('--chart-border').trim(),
            getComputedStyle(document.documentElement).getPropertyValue('--chart-secondary-border').trim()
          ],
          borderWidth: 1
        }]
      },
      options: {
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              color: getComputedStyle(document.documentElement).getPropertyValue('--text-primary').trim()
            }
          }
        }
      }
    });

    // Dark mode integration with error handling
    window.addEventListener('message', function (event) {
      try {
        if (event.data && event.data.type === 'themeChange' && ['light', 'dark'].includes(event.data.theme)) {
          document.documentElement.setAttribute('data-theme', event.data.theme);
          // Update charts to reflect new theme colors
          promosPerUserCtx.canvas.dispatchEvent(new Event('themeChange'));
          usersWithPromosCtx.canvas.dispatchEvent(new Event('themeChange'));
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

    // Update chart colors on theme change
    [promosPerUserCtx, usersWithPromosCtx].forEach(ctx => {
      ctx.canvas.addEventListener('themeChange', function () {
        const chart = Chart.getChart(ctx.canvas.id);
        if (chart) {
          chart.data.datasets.forEach((dataset, index) => {
            if (ctx.canvas.id === 'promosPerUserChart') {
              dataset.backgroundColor = getComputedStyle(document.documentElement).getPropertyValue('--chart-bg').trim();
              dataset.borderColor = getComputedStyle(document.documentElement).getPropertyValue('--chart-border').trim();
            } else {
              dataset.backgroundColor = [
                getComputedStyle(document.documentElement).getPropertyValue('--chart-bg').trim(),
                getComputedStyle(document.documentElement).getPropertyValue('--chart-secondary-bg').trim()
              ];
              dataset.borderColor = [
                getComputedStyle(document.documentElement).getPropertyValue('--chart-border').trim(),
                getComputedStyle(document.documentElement).getPropertyValue('--chart-secondary-border').trim()
              ];
            }
          });
          chart.options.plugins.legend.labels.color = getComputedStyle(document.documentElement).getPropertyValue('--text-primary').trim();
          chart.update();
        }
      });
    });
  </script>
</body>
</html>
<?php
include_once '../controller/NotificationController.php';
include_once '../config.php';

$controller = new ReclamationController();

// Gestion de la recherche
$searchTerm = isset($_GET['q']) ? trim($_GET['q']) : '';
$liste = $searchTerm ? $controller->rechercherReclamations($searchTerm) : $controller->getAllReclamations();
?>

<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Réclamations</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600&display=swap">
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

        [data-theme="dark"] .container {
            background-color: var(--secondary-color);
            border-color: rgba(255, 255, 255, 0.1);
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

        .filter-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px 24px;
        }

        .search-box {
            flex: 1;
            max-width: 400px;
        }

        .search-box form {
            display: flex;
            border: 1px solid var(--accent-color);
            border-radius: var(--border-radius-sm);
            padding: 10px 16px;
            transition: all var(--transition-speed);
        }

        .search-box input {
            flex: 1;
            border: none;
            outline: none;
            padding: 0 10px;
            font-size: 0.95rem;
            color: var(--text-primary);
            background-color: transparent;
        }

        [data-theme="dark"] .search-box form {
            background-color: var(--secondary-color);
            border-color: var(--accent-hover);
        }

        [data-theme="dark"] .search-box input {
            color: var(--text-primary);
        }

        .search-box form:focus-within {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
        }

        .search-box button {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0 8px;
            display: flex;
            align-items: center;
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
            margin-top: 16px;
        }

        thead {
            position: sticky;
            top: 0;
            z-index: 10;
        }

        th {
            background-color: var(--secondary-color);
            color: white;
            font-weight: 600;
            padding: 10px;
            text-align: left;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            border-bottom: 3px solid var(--gold-accent);
            line-height: 1.2;
        }

        th:first-child {
            border-top-left-radius: var(--border-radius-sm);
        }

        th:last-child {
            border-top-right-radius: var(--border-radius-sm);
        }

        td {
            padding: 0.8rem;
            border-bottom: 1px solid var(--table-border);
            vertical-align: middle;
            background-color: white;
            font-size: 0.85rem;
            line-height: 1.3;
        }

        [data-theme="dark"] td {
            background-color: var(--secondary-color);
        }

        tr:last-child td:first-child {
            border-bottom-left-radius: var(--border-radius-sm);
        }

        tr:last-child td:last-child {
            border-bottom-right-radius: var(--border-radius-sm);
        }

        tr:hover td {
            background-color: var(--table-row-hover);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 16px;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: capitalize;
        }

        .status-non-traite {
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger-color);
            border: 1px solid var(--danger-color);
        }

        .status-traite {
            background-color: rgba(19, 229, 26, 0.27);
            color: var(--success-color);
            border: 1px solid var(--success-color);
        }

        .btn-action {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all var(--transition-speed);
            font-size: 12px;
            min-width: 70px;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin: 2px;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.4);
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
        }

        .no-results {
            text-align: center;
            padding: 16px;
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            body {
                font-size: 13px;
                padding: 15px;
            }

            .container {
                margin: 15px auto;
            }

            .header {
                padding: 16px;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            h1 {
                font-size: 1.8rem;
            }

            .filter-container {
                padding: 16px;
            }

            .search-box {
                max-width: 100%;
            }

            .table-container {
                padding: 0 16px 16px;
            }

            th, td {
                padding: 8px 6px;
                font-size: 0.8rem;
            }

            .btn-action {
                padding: 6px 10px;
                font-size: 11px;
                min-width: 60px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Liste des Réclamations</h1>
        </div>
        <div class="filter-container">
            <div class="search-box">
                <form method="GET" action="">
                    <input type="text" name="q" placeholder="Rechercher des réclamations..." 
                           value="<?= htmlspecialchars($searchTerm) ?>" aria-label="Rechercher une réclamation par description">
                    <button type="submit" aria-label="Rechercher">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
        <div class="table-container">
            <?php if (empty($liste)): ?>
                <p class="no-results">Aucune réclamation trouvée.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID Réclamation</th>
                            
                            <th>Type de Réclamation</th>
                            <th>Description</th>
                            <th>Date de Réclamation</th>
                            <th>Statut</th>
                            <th>Commentaire</th>
                            <th>Date de mise à jour</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($liste as $reclamation) { ?>
                            <tr>
                                <td><?= ($reclamation['id_reclamation']) ?></td>
                                
                                <td><?=  ($reclamation['type_reclamation'])  ?></td>
                                <td><?= ($reclamation['description']) ?></td>
                                <td><?= ($reclamation['date_reclamation']) ?></td>
                                <td>
                                    <span class="status status-<?= $reclamation['statut'] === 'traite' ? 'traite' : 'non-traite' ?>">
                                        <?= ($reclamation['statut'] ?? 'non traité') ?>
                                    </span>
                                </td>
                                <td><?= ($reclamation['reponse'] ?? '') ?></td>
                                <td><?= ($reclamation['date_mise_a_jour'] ?? '') ?></td>
                                <td>
                                    <a href="modifier_reclamation.php?id=<?= ($reclamation['id_reclamation']) ?>" 
                                       class="btn-action btn-primary" 
                                       aria-label="Modifier la réclamation">Modifier</a>
                                    <a href="supprimer_reclamation.php?id=<?= ($reclamation['id_reclamation']) ?>" 
                                       class="btn-action btn-danger" 
                                       onclick="return confirm('Voulez-vous vraiment supprimer cette réclamation ?')" 
                                       aria-label="Supprimer la réclamation">Supprimer</a>
                                    <a href="repondre.php?id=<?= ($reclamation['id_reclamation']) ?>" 
                                       class="btn-action btn-success" 
                                       aria-label="Répondre à la réclamation">Répondre</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme || 'light');
        }

        window.addEventListener('DOMContentLoaded', function () {
            if (window.parent !== window) {
                window.parent.postMessage({ type: 'getTheme' }, '*');
            } else {
                applyTheme(localStorage.getItem('theme'));
            }
        });

        window.addEventListener('message', function (event) {
            if (event.data.type === 'themeChange') {
                applyTheme(event.data.theme);
            }
        });
    </script>
</body>
</html>
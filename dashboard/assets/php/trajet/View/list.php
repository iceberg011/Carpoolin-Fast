<?php
include_once '../config.php';
include_once '../Controller/TrajetC.php';

$trajetC = new TrajetC();

// Paramètres de tri
$tri_colonne = isset($_GET['tri']) ? $_GET['tri'] : 'date_heure_depart';
$tri_ordre = isset($_GET['ordre']) ? $_GET['ordre'] : 'ASC';

// Paramètres de recherche
$recherche = isset($_GET['recherche']) ? $_GET['recherche'] : '';
$filtre = isset($_GET['filtre']) ? $_GET['filtre'] : 'tous';

// Récupération des trajets avec tri et recherche
$liste = $trajetC->afficherTrajets($tri_colonne, $tri_ordre, $recherche, $filtre);

// Gestion des messages de succès/erreur
$success = $_GET['success'] ?? null;
$error = $_GET['error'] ?? null;

// Fonction pour construire l'URL de tri
function buildSortUrl($colonne) {
    global $tri_colonne, $tri_ordre, $recherche, $filtre;
    $nouvel_ordre = ($tri_colonne == $colonne && $tri_ordre == 'ASC') ? 'DESC' : 'ASC';
    return "?tri={$colonne}&ordre={$nouvel_ordre}&recherche={$recherche}&filtre={$filtre}";
}

// Fonction pour obtenir l'icône de tri
function getSortIcon($colonne) {
    global $tri_colonne, $tri_ordre;
    if ($tri_colonne != $colonne) {
        return '<i class="fas fa-sort"></i>';
    }
    return ($tri_ordre == 'ASC') ? '<i class="fas fa-sort-up"></i>' : '<i class="fas fa-sort-down"></i>';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des trajets</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <script>
        // Synchroniser le thème avec le parent si dans un iframe
        if (window.parent !== window) {
            const syncTheme = () => {
                const parentTheme = window.parent.document.documentElement.getAttribute('data-theme');
                document.documentElement.setAttribute('data-theme', parentTheme || 'light');
            };
            
            syncTheme();
            
            const observer = new MutationObserver(syncTheme);
            observer.observe(window.parent.document.documentElement, {
                attributes: true,
                attributeFilter: ['data-theme']
            });
        } else {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        }
    </script>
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
            --input-bg: #ffffff;
            --input-border: #dcdfe5;
            --input-focus-border: #66bb6a;
            --input-focus-shadow: rgba(76, 175, 80, 0.25);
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
            --input-bg: #2d2d2d;
            --input-border: #444444;
            --input-focus-border: #66bb6a;
            --input-focus-shadow: rgba(76, 175, 80, 0.25);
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

        .text-lead {
            font-size: 1.1rem;
            line-height: 1.7;
            color: rgba(255,255,255,0.9);
            margin-top: 0.5rem;
        }

        /* Tableau stylisé */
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

        thead {
            position: sticky;
            top: 0;
            z-index: 10;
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
            cursor: pointer;
        }

        th a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        th:first-child {
            border-top-left-radius: var(--border-radius-sm);
        }

        th:last-child {
            border-top-right-radius: var(--border-radius-sm);
        }

        td {
            padding: 1.1rem 1rem;
            border-bottom: 1px solid var(--table-border);
            vertical-align: middle;
            background-color: white;
            font-size: 0.95rem;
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

        /* Styles de texte spécifiques */
        .driver-name {
            font-weight: 500;
            color: var(--secondary-color);
            white-space: nowrap;
        }

        .vehicle-info {
            font-weight: 400;
        }

        .vehicle-model {
            font-weight: 500;
            color: var(--secondary-color);
        }

        .date-time {
            font-family: 'Inter', monospace;
            font-weight: 500;
            white-space: nowrap;
        }

        .date {
            color: var(--secondary-color);
        }

        .time {
            color: var(--primary-color);
            font-weight: 600;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .status-active {
            background-color: rgba(76, 175, 80, 0.1);
            color: var(--success-color);
            border: 1px solid var(--success-color);
        }

        .status-pending {
            background-color: rgba(255, 152, 0, 0.1);
            color: var(--warning-color);
            border: 1px solid var(--warning-color);
        }

        .status-canceled {
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger-color);
            border: 1px solid var(--danger-color);
        }

        /* Boutons */
        .button-group {
            display: flex;
            gap: 8px;
        }

        .button {
            padding: 8px 16px;
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 13px;
            min-width: 80px;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .button i {
            margin-right: 8px;
            font-size: 12px;
        }

        .add-button { 
            background-color: var(--primary-color);
            color: white; 
            box-shadow: 0 2px 6px rgba(46, 125, 50, 0.3);
        }
        .add-button:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.4);
        }

        .edit-button { 
            background-color: var(--accent-color);
            color: white; 
            box-shadow: 0 2px 6px rgba(76, 175, 80, 0.3);
        }
        .edit-button:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.4);
        }

        .delete-button { 
            background-color: var(--danger-color);
            color: white; 
            box-shadow: 0 2px 6px rgba(244, 67, 54, 0.3);
        }
        .delete-button:hover {
            background-color: #e53935;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(244, 67, 54, 0.4);
        }

        .search-button {
            background-color: var(--secondary-color);
            color: white;
            box-shadow: 0 2px 6px rgba(33, 33, 33, 0.3);
        }
        
        .search-button:hover {
            background-color: #000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(33, 33, 33, 0.4);
        }

        .reset-button {
            background-color: #757575;
            color: white;
            box-shadow: 0 2px 6px rgba(117, 117, 117, 0.3);
        }
        
        .reset-button:hover {
            background-color: #616161;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(117, 117, 117, 0.4);
        }

        /* Messages */
        .message {
            padding: 14px 20px;
            margin: 20px 24px 0;
            border-radius: var(--border-radius-sm);
            display: flex;
            align-items: center;
            animation: slideIn 0.3s ease-out;
            font-size: 14px;
            border-left: 4px solid transparent;
        }

        .message i {
            margin-right: 12px;
            font-size: 16px;
        }

        .success { 
            background-color: rgba(76, 175, 80, 0.15); 
            color: var(--success-color); 
            border-left-color: var(--success-color);
        }

        .error { 
            background-color: rgba(244, 67, 54, 0.15); 
            color: var(--danger-color); 
            border-left-color: var(--danger-color);
        }

        /* Animation */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Badge pour les places */
        .places-badge {
            display: inline-block;
            padding: 6px 10px;
            background-color: rgba(46, 125, 50, 0.1);
            color: var(--primary-color);
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(46, 125, 50, 0.3);
        }

        /* Itinéraire */
        .route {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .route-from {
            font-weight: 600;
            color: var(--secondary-color);
        }

        .route-to {
            color: var(--text-secondary);
            position: relative;
            padding-left: 16px;
        }

        .route-to::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 12px;
            height: 12px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232e7d32'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
        }

        /* Barre de recherche */
        .search-container {
            padding: 20px 24px 0;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .search-group {
            flex: 1;
            min-width: 200px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 10px 16px;
            border-radius: var(--border-radius-sm);
            border: 1px solid var(--input-border);
            background-color: var(--input-bg);
            color: var(--text-primary);
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--input-focus-border);
            box-shadow: 0 0 0 3px var(--input-focus-shadow);
        }

        .search-input::placeholder {
            color: var(--text-secondary);
            opacity: 0.7;
        }

        .search-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 14px;
        }

        .filter-group {
            flex: 0 0 200px;
        }

        .filter-select {
            width: 100%;
            padding: 10px 16px;
            border-radius: var(--border-radius-sm);
            border: 1px solid var(--input-border);
            background-color: var(--input-bg);
            color: var(--text-primary);
            font-size: 14px;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232e7d32'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 40px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--input-focus-border);
            box-shadow: 0 0 0 3px var(--input-focus-shadow);
        }

        .search-actions {
            display: flex;
            gap: 8px;
        }

        /* Compteur de résultats */
        .results-count {
            padding: 12px 24px 0;
            color: var(--text-secondary);
            font-size: 14px;
            font-style: italic;
        }

        /* Loading spinner */
        .loading-spinner {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .loading-spinner.active {
            opacity: 1;
            visibility: visible;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid var(--primary-color);
            border-top: 4px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Dark mode adjustments */
        [data-theme="dark"] .container {
            background-color: var(--secondary-color);
            border-color: rgba(255, 255, 255, 0.1);
        }

        [data-theme="dark"] td {
            background-color: var(--secondary-color);
        }

        [data-theme="dark"] .driver-name,
        [data-theme="dark"] .vehicle-model,
        [data-theme="dark"] .route-from {
            color: white;
        }

        [data-theme="dark"] .loading-spinner {
            background-color: rgba(18, 18, 18, 0.8);
        }

        /* Gestion des résultats vides */
        .no-results {
            padding: 30px;
            text-align: center;
            color: var(--text-secondary);
            font-style: italic;
            background-color: rgba(0, 0, 0, 0.02);
            border-radius: var(--border-radius-sm);
            margin: 20px 24px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                font-size: 14px;
                padding: 15px;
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
            
            .table-container {
                padding: 0 16px 16px;
            }
            
            th, td {
                padding: 12px 8px;
            }
            
            .button {
                padding: 8px 12px;
                font-size: 12px;
                min-width: auto;
            }

            .search-container {
                flex-direction: column;
                padding: 16px 16px 0;
            }

            .search-group, .filter-group {
                width: 100%;
                flex: 0 0 100%;
            }

            .search-actions {
                width: 100%;
                justify-content: space-between;
            }

            .search-actions .button {
                flex: 1;
            }
        }
    </style>
</head>
<body>
<div class="loading-spinner" id="loadingSpinner">
    <div class="spinner"></div>
</div>

<div class="container">
    <div class="header">
        <div>
            <h1>Gestion des Trajets</h1>
            <p class="text-lead">Liste complète des trajets programmés</p>
        </div>
        <a href="add.php" class="button add-button">
            <i class="fas fa-plus"></i> Nouveau Trajet
        </a>
    </div>

    <?php if (($success)): ?>
        <div class="message success">
            <i class="fas fa-check-circle"></i><?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if (($error)): ?>
        <div class="message error">
            <i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    
    <form action="" method="GET" class="search-container">
        <div class="search-group">
            <input type="text" name="recherche" class="search-input" placeholder="Rechercher un trajet, conducteur, lieu..." value="<?= htmlspecialchars($recherche) ?>">
            <i class="fas fa-search search-icon"></i>
        </div>
        <div class="filter-group">
            
<select name="filtre" class="filter-select">
                <option value="tous" <?= $filtre == 'tous' ? 'selected' : '' ?>>Tous les statuts</option>
                <option value="planifié" <?= $filtre == 'planifié' ? 'selected' : '' ?>>Planifiés</option>
                <option value="en cours" <?= $filtre == 'en cours' ? 'selected' : '' ?>>En cours</option>
                <option value="terminé" <?= $filtre == 'terminé' ? 'selected' : '' ?>>Terminés</option>
                <option value="annulé" <?= $filtre == 'annulé' ? 'selected' : '' ?>>Annulés</option>
            </select>
        </div>
        <div class="search-actions">
            <button type="submit" class="button search-button">
                <i class="fas fa-search"></i> Rechercher
            </button>
            <a href="index.php" class="button reset-button">
                <i class="fas fa-times"></i> Réinitialiser
            </a>
        </div>
        <input type="hidden" name="tri" value="<?= htmlspecialchars($tri_colonne) ?>">
        <input type="hidden" name="ordre" value="<?= htmlspecialchars($tri_ordre) ?>">
    </form>
    
    <div class="results-count">
        <?= count($liste) ?> trajet(s) trouvé(s)
    </div>
    
    <div class="table-container">
        <?php if (count($liste) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th><a href="<?= buildSortUrl('id_trajet') ?>">ID <?= getSortIcon('id_trajet') ?></a></th>
                    <th><a href="<?= buildSortUrl('nom_conducteur') ?>">Conducteur <?= getSortIcon('nom_conducteur') ?></a></th>
                    <th><a href="<?= buildSortUrl('marque_vehicule') ?>">Véhicule <?= getSortIcon('marque_vehicule') ?></a></th>
                    <th><a href="<?= buildSortUrl('lieu_depart') ?>">Itinéraire <?= getSortIcon('lieu_depart') ?></a></th>
                    <th><a href="<?= buildSortUrl('date_heure_depart') ?>">Date & Heure <?= getSortIcon('date_heure_depart') ?></a></th>
                    <th><a href="<?= buildSortUrl('nb_places_disponibles') ?>">Places <?= getSortIcon('nb_places_disponibles') ?></a></th>
                    <th><a href="<?= buildSortUrl('prix_par_place') ?>">Prix <?= getSortIcon('prix_par_place') ?></a></th>
                    <th><a href="<?= buildSortUrl('statut') ?>">Statut <?= getSortIcon('statut') ?></a></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($liste as $trajet): 
                    $statusClass = '';
                    switch(strtolower($trajet['statut'])) {
                        case 'actif': $statusClass = 'status-active'; break;
                        case 'en attente': $statusClass = 'status-pending'; break;
                        case 'annulé': $statusClass = 'status-canceled'; break;
                        default: $statusClass = 'status-active';
                    }
                ?>
                    <tr>
                        <td>#<?= htmlspecialchars($trajet['id_trajet']) ?></td>
                        <td>
                            <span class="driver-name"><?= htmlspecialchars($trajet['prenom_conducteur'] . ' ' . $trajet['nom_conducteur']) ?></span>
                        </td>
                        <td>
                            <span class="vehicle-info">
                                <span class="vehicle-model"><?= htmlspecialchars($trajet['marque_vehicule']) ?></span>
                                <?= htmlspecialchars($trajet['modele_vehicule']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="route">
                                <span class="route-from"><?= htmlspecialchars($trajet['lieu_depart']) ?></span>
                                <span class="route-to"><?= htmlspecialchars($trajet['lieu_arrivee']) ?></span>
                            </div>
                        </td>
                        <td class="date-time">
                            <span class="date"><?= date('d/m/Y', strtotime($trajet['date_heure_depart'])) ?></span><br>
                            <span class="time"><?= date('H:i', strtotime($trajet['date_heure_depart'])) ?></span>
                        </td>
                        <td><span class="places-badge"><?= htmlspecialchars($trajet['nb_places_disponibles']) ?> places</span></td>
                        <td style="font-weight: 600; color: var(--primary-color);"><?= htmlspecialchars($trajet['prix_par_place']) ?> €</td>
                        <td><span class="status <?= $statusClass ?>"><?= htmlspecialchars($trajet['statut']) ?></span></td>
                        <td>
                            <div class="button-group">
                                <a href="modi.php?id=<?= $trajet['id_trajet'] ?>" class="button edit-button" title="Modifier">
                                    <i class="fas fa-edit"></i> Modif
                                </a>
                                <a href="delete.php?id=<?= $trajet['id_trajet'] ?>" 
                                   class="button delete-button" 
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce trajet ?')"
                                   title="Supprimer">
                                   <i class="fas fa-trash-alt"></i> Suppr
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
</table>
        <?php else: ?>
        <div class="no-results">
            <i class="fas fa-search" style="font-size: 24px; color: var(--text-secondary); margin-bottom: 10px;"></i>
            <p>Aucun trajet ne correspond à votre recherche</p>
            <p style="font-size: 0.9em; margin-top: 5px;">Essayez de modifier vos critères de recherche ou <a href="index.php" style="color: var(--primary-color);">réinitialisez la recherche</a></p>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const links = document.querySelectorAll('a[href]');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const searchForm = document.querySelector('.search-container form');
        
        // Gestionnaire pour les liens de navigation
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                if (!this.classList.contains('delete-button') && this.getAttribute('href') !== '#') {
                    loadingSpinner.classList.add('active');
                }
            });
        });
        
        // Gestionnaire pour le formulaire de recherche
        searchForm.addEventListener('submit', function() {
            loadingSpinner.classList.add('active');
        });
        
        // Masquer le spinner une fois la page chargée
        window.addEventListener('load', function() {
            loadingSpinner.classList.remove('active');
        });

        // Animation des messages de notification (succès/erreur)
        const messages = document.querySelectorAll('.message');
        if (messages.length > 0) {
            setTimeout(() => {
                messages.forEach(message => {
                    message.style.opacity = '0';
                    message.style.transform = 'translateY(-10px)';
                    message.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    
                    setTimeout(() => {
                        message.style.display = 'none';
                    }, 500);
                });
            }, 5000);
        }
    });
</script>
</body>
</html>
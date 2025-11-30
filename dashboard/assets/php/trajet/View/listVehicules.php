<?php
include_once  '../Controller/VehiculeC.php';
$vehiculeC = new VehiculeC();

// Récupération des paramètres de tri
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'id_vehicule';
$order = isset($_GET['order']) ? $_GET['order'] : 'ASC';

// Validation des paramètres de tri
$allowed_columns = ['id_vehicule', 'marque', 'modele', 'couleur', 'plaque_immatriculation', 'nb_places', 'nom'];
if (!in_array($sort_by, $allowed_columns)) {
    $sort_by = 'id_vehicule';
}
if ($order !== 'ASC' && $order !== 'DESC') {
    $order = 'ASC';
}

// Récupération du paramètre de recherche
$search_term = isset($_GET['search']) ? $_GET['search'] : '';

// Récupération des véhicules avec tri et recherche
$vehicules = $vehiculeC->listeVehiculesTries($sort_by, $order, $search_term);

// Détermine l'ordre inverse pour les liens de tri
$reverse_order = ($order == 'ASC') ? 'DESC' : 'ASC';

// Fonction pour générer les liens de tri
function getSortLink($column, $current_sort, $current_order, $search_term) {
    $new_order = ($current_sort == $column && $current_order == 'ASC') ? 'DESC' : 'ASC';
    $search_param = !empty($search_term) ? "&search=" . urlencode($search_term) : "";
    return "?sort=$column&order=$new_order" . $search_param;
}

// Fonction pour afficher les icônes de tri
function getSortIcon($column, $current_sort, $current_order) {
    if ($current_sort != $column) {
        return '<i class="fas fa-sort"></i>';
    } else {
        return ($current_order == 'ASC') ? '<i class="fas fa-sort-up"></i>' : '<i class="fas fa-sort-down"></i>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Véhicules</title>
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

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 24px;
        background-color: var(--primary-color);
        color: white;
        border-bottom: 3px solid var(--gold-accent);
    }

    h1, h2 {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    h1 {
        font-size: 2.2rem;
        color: white;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    h2 {
        font-size: 1.8rem;
        color: #2e7d32;
        margin: 24px 24px 16px;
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
    .owner-name {
        font-weight: 500;
        color: var(--secondary-color);
    }

    .vehicle-model {
        font-weight: 500;
    }

    /* Boutons */
    .button-group {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0 24px 20px;
    }

    .search-container {
        display: flex;
        align-items: center;
        flex: 1;
        max-width: 400px;
        position: relative;
    }

    .search-input {
        padding: 10px 40px 10px 16px;
        border-radius: var(--border-radius-sm);
        border: 1px solid #ddd;
        width: 100%;
        font-family: inherit;
        font-size: 14px;
        transition: all 0.3s;
    }

    .search-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.15);
        outline: none;
    }

    .search-button {
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
        width: 40px;
        background: none;
        border: none;
        color: var(--text-secondary);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .search-button:hover {
        color: var(--primary-color);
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

    /* Action buttons */
    .action-btns {
        display: flex;
        gap: 8px;
        white-space: nowrap;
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

    /* Indicateur de résultats */
    .results-info {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin: 0 24px 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .reset-search {
        font-size: 0.8rem;
        color: var(--primary-color);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        margin-left: 8px;
    }

    .reset-search i {
        font-size: 0.7rem;
        margin-right: 4px;
    }

    .reset-search:hover {
        text-decoration: underline;
    }

    .no-results {
        padding: 40px 0;
        text-align: center;
        color: var(--text-secondary);
        font-style: italic;
    }

    /* Dark mode adjustments */
    [data-theme="dark"] .container {
        background-color: var(--secondary-color);
        border-color: rgba(255, 255, 255, 0.1);
    }

    [data-theme="dark"] td {
        background-color: var(--secondary-color);
    }

    [data-theme="dark"] .owner-name,
    [data-theme="dark"] .vehicle-model {
        color: white;
    }

    [data-theme="dark"] .search-input {
        background-color: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.1);
        color: white;
    }

    [data-theme="dark"] .search-input::placeholder {
        color: rgba(255, 255, 255, 0.4);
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
        
        h2 {
            font-size: 1.5rem;
            margin: 16px 16px 12px;
        }
        
        .table-container {
            padding: 0 16px 16px;
        }
        
        th, td {
            padding: 12px 8px;
        }
        
        .button-group {
            margin: 0 16px 16px;
            flex-direction: column;
            gap: 12px;
            align-items: stretch;
        }
        
        .search-container {
            max-width: none;
            margin-bottom: 12px;
        }
        
        .button {
            padding: 8px 12px;
            font-size: 12px;
            min-width: auto;
        }
        
        .action-btns {
            flex-direction: column;
            gap: 6px;
        }

        th a {
            flex-direction: column;
            gap: 4px;
        }
    }
</style>
</head>
<body>
<div class="container">
    <h2>Gestion des Véhicules</h2>
    
    <div class="button-group">
        <form class="search-container" action="" method="GET">
            <!-- Préservation des paramètres de tri lors de la recherche -->
            <?php if (isset($_GET['sort']) && isset($_GET['order'])): ?>
                <input type="hidden" name="sort" value="<?= htmlspecialchars($sort_by) ?>">
                <input type="hidden" name="order" value="<?= htmlspecialchars($order) ?>">
            <?php endif; ?>
            <input type="text" name="search" placeholder="Rechercher un véhicule..." class="search-input" value="<?= htmlspecialchars($search_term) ?>">
            <button type="submit" class="search-button">
                <i class="fas fa-search"></i>
            </button>
        </form>
        <a href="addVehicule.php" class="button add-button">
            <i class="fas fa-plus"></i> Ajouter un véhicule
        </a>
    </div>

    <?php if (!empty($search_term)): ?>
    <div class="results-info">
        <i class="fas fa-filter"></i>
        Résultats pour "<?= htmlspecialchars($search_term) ?>"
        <a href="?<?= !empty($sort_by) ? "sort=$sort_by&order=$order" : "" ?>" class="reset-search">
            <i class="fas fa-times"></i> Effacer
        </a>
    </div>
    <?php endif; ?>

    <div class="table-container">
        <?php if (count($vehicules) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th><a href="<?= getSortLink('id_vehicule', $sort_by, $order, $search_term) ?>">ID <?= getSortIcon('id_vehicule', $sort_by, $order) ?></a></th>
                    <th><a href="<?= getSortLink('marque', $sort_by, $order, $search_term) ?>">Marque <?= getSortIcon('marque', $sort_by, $order) ?></a></th>
                    <th><a href="<?= getSortLink('modele', $sort_by, $order, $search_term) ?>">Modèle <?= getSortIcon('modele', $sort_by, $order) ?></a></th>
                    <th><a href="<?= getSortLink('couleur', $sort_by, $order, $search_term) ?>">Couleur <?= getSortIcon('couleur', $sort_by, $order) ?></a></th>
                    <th><a href="<?= getSortLink('plaque_immatriculation', $sort_by, $order, $search_term) ?>">Plaque <?= getSortIcon('plaque_immatriculation', $sort_by, $order) ?></a></th>
                    <th><a href="<?= getSortLink('nb_places', $sort_by, $order, $search_term) ?>">Places <?= getSortIcon('nb_places', $sort_by, $order) ?></a></th>
                    <th><a href="<?= getSortLink('nom', $sort_by, $order, $search_term) ?>">Propriétaire <?= getSortIcon('nom', $sort_by, $order) ?></a></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vehicules as $vehicule): ?>
                <tr>
                    <td><?= htmlspecialchars($vehicule['id_vehicule']) ?></td>
                    <td><?= htmlspecialchars($vehicule['marque']) ?></td>
                    <td><?= htmlspecialchars($vehicule['modele']) ?></td>
                    <td><?= htmlspecialchars($vehicule['couleur']) ?></td>
                    <td><?= htmlspecialchars($vehicule['plaque_immatriculation']) ?></td>
                    <td><?= htmlspecialchars($vehicule['nb_places']) ?></td>
                    <td class="owner-name"><?= htmlspecialchars($vehicule['prenom'] . ' ' . $vehicule['nom']) ?></td>
                    <td class="action-btns">
                        <a href="editVehicule.php?id=<?= $vehicule['id_vehicule'] ?>" 
                           class="button edit-button" title="Modifier">
                            <i class="fas fa-edit"></i> Modif
                        </a>
                        <a href="deleteVehicule.php?id=<?= $vehicule['id_vehicule'] ?>" 
                           class="button delete-button" title="Supprimer"
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce véhicule?')">
                           <i class="fas fa-trash-alt"></i> Suppr
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-results">
            <i class="fas fa-search" style="font-size: 3rem; color: #ccc; margin-bottom: 16px; display: block;"></i>
            <p>Aucun véhicule ne correspond à votre recherche</p>
            <?php if (!empty($search_term)): ?>
            <p><a href="?<?= !empty($sort_by) ? "sort=$sort_by&order=$order" : "" ?>" class="reset-search">
                <i class="fas fa-arrow-left"></i> Retour à la liste complète
            </a></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
<?php
include_once '../Controller/CommandeC.php';
include_once '../Model/Commande.php';

$commandeC = new CommandeC();

// Search functionality
$searchQuery = isset($_GET['search']) ? $_GET['search'] : '';

// Sort functionality
$sortField = isset($_GET['sort']) ? $_GET['sort'] : 'id_commande';
$sortDirection = isset($_GET['direction']) ? $_GET['direction'] : 'DESC';

// Handle deletion
if (isset($_GET['delete_id'])) {
    $result = $commandeC->deleteCommande($_GET['delete_id']);
    if ($result['success']) {
        $message = "Réservation supprimée avec succès";
    } else {
        $message = $result['message'] ?? "Erreur lors de la suppression";
    }
}

// Get commandes with search and sort parameters
$commandes = $commandeC->searchAndSortCommandes($searchQuery, $sortField, $sortDirection);

// Function to generate sort URL
function getSortUrl($field, $currentSortField, $currentSortDirection) {
    $direction = ($field == $currentSortField && $currentSortDirection == 'ASC') ? 'DESC' : 'ASC';
    $search = isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '';
    return "?sort=" . $field . "&direction=" . $direction . $search;
}

// Function to display sort icon
function getSortIcon($field, $currentSortField, $currentSortDirection) {
    if ($field != $currentSortField) {
        return '<i class="fas fa-sort text-muted"></i>';
    }
    return ($currentSortDirection == 'ASC') 
        ? '<i class="fas fa-sort-up"></i>' 
        : '<i class="fas fa-sort-down"></i>';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Réservations</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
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
            --info-color: #2196f3;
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
            padding: 24px;
        }

        [data-theme="dark"] .container {
            background-color: var(--secondary-color);
            border-color: rgba(255, 255, 255, 0.1);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 600;
            letter-spacing: -0.5px;
            line-height: 1.2;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
        }

        /* Search bar and controls */
        .controls-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-container {
            position: relative;
            flex-grow: 1;
            max-width: 500px;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px 12px 42px;
            border-radius: var(--border-radius-sm);
            border: 1px solid var(--table-border);
            font-size: 14px;
            background-color: white;
            color: var(--text-primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        [data-theme="dark"] .search-input {
            background-color: var(--secondary-color);
            border-color: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
        }

        .search-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
            outline: none;
        }

        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 16px;
        }

        .search-button {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background-color: var(--primary-color);
            color: white;
            border: none;
            height: 32px;
            width: 32px;
            border-radius: var(--border-radius-sm);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .search-button:hover {
            background-color: var(--primary-hover);
        }

        /* Messages */
        .message {
            padding: 14px 20px;
            margin: 0 0 24px;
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

        /* Boutons */
        .btn {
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

        .btn i {
            margin-right: 8px;
            font-size: 12px;
        }

        .btn-add { 
            background-color: var(--primary-color);
            color: white; 
            box-shadow: 0 2px 6px rgba(46, 125, 50, 0.3);
            padding: 10px 16px;
            font-size: 14px;
        }
        .btn-add:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.4);
        }

        .btn-edit { 
            background-color: var(--accent-color);
            color: white; 
            box-shadow: 0 2px 6px rgba(76, 175, 80, 0.3);
        }
        .btn-edit:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.4);
        }

        .btn-delete { 
            background-color: var(--danger-color);
            color: white; 
            box-shadow: 0 2px 6px rgba(244, 67, 54, 0.3);
        }
        .btn-delete:hover {
            background-color: #e53935;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(244, 67, 54, 0.4);
        }
        
        .btn-reset {
            background-color: #e0e0e0;
            color: var(--text-secondary);
            box-shadow: none;
        }
        
        .btn-reset:hover {
            background-color: #d5d5d5;
        }

        /* Sort headers */
        .sort-header {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--primary-color);
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 5px;
        }

        .sort-header:hover {
            color: var(--primary-hover);
        }

        /* Cartes de réservation */
        .reservations-list {
            display: grid;
            gap: 16px;
        }

        .reservation-card {
            border: 1px solid var(--table-border);
            border-radius: var(--border-radius-sm);
            padding: 20px;
            background-color: white;
            transition: all var(--transition-speed);
            box-shadow: var(--shadow);
        }

        [data-theme="dark"] .reservation-card {
            background-color: var(--secondary-color);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .reservation-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .reservation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--table-border);
        }

        .reservation-id {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 1.1rem;
        }

        .reservation-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: capitalize;
        }

        .status-pending { 
            background-color: rgba(255, 152, 0, 0.1);
            color: var(--warning-color);
            border: 1px solid var(--warning-color);
        }
        .status-paid { 
            background-color: rgba(76, 175, 80, 0.1);
            color: var(--success-color);
            border: 1px solid var(--success-color);
        }
        .status-refunded { 
            background-color: rgba(33, 150, 243, 0.1);
            color: var(--info-color);
            border: 1px solid var(--info-color);
        }
        .status-failed { 
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger-color);
            border: 1px solid var(--danger-color);
        }

        .reservation-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        .reservation-details div {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .reservation-details strong {
            color: var(--text-primary);
            font-weight: 500;
        }

        .reservation-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 16px;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .price-badge {
            background-color: rgba(46, 125, 50, 0.1);
            color: var(--primary-color);
            border: 1px solid rgba(46, 125, 50, 0.3);
        }

        /* Itinéraire */
        .route {
            display: flex;
            gap: 4px;
        }

        .route-separator {
            color: var(--text-secondary);
        }

        /* Animation */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Sorting options */
        .sort-options {
            display: flex;
            gap: 24px;
            margin-top: 16px;
            padding: 16px;
            background-color: rgba(0, 0, 0, 0.02);
            border-radius: var(--border-radius-sm);
            flex-wrap: wrap;
        }

        [data-theme="dark"] .sort-options {
            background-color: rgba(255, 255, 255, 0.05);
        }

        /* Results count */
        .results-count {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 16px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                font-size: 14px;
                padding: 15px;
            }
            
            .container {
                padding: 16px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .reservation-details {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .btn {
                padding: 8px 12px;
                font-size: 12px;
                min-width: auto;
            }
            
            .reservation-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .reservation-status {
                align-self: flex-start;
            }
            
            .controls-wrapper {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-container {
                max-width: none;
            }
            
            .sort-options {
                flex-direction: column;
                gap: 12px;
            }
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: 2rem;
            margin-bottom: 16px;
            color: var(--text-secondary);
            opacity: 0.5;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Gestion des Réservations</h1>
    
    <?php if (isset($message)): ?>
        <div class="message <?= strpos($message, 'succès') !== false ? 'success' : 'error' ?>">
            <i class="fas <?= strpos($message, 'succès') !== false ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>
    
    <div class="controls-wrapper">
        <div class="search-container">
            <form action="" method="GET" id="searchForm">
                <i class="fas fa-search search-icon"></i>
                <input type="text" name="search" class="search-input" placeholder="Rechercher par nom, trajet, statut..." 
                       value="<?= htmlspecialchars($searchQuery) ?>">
                <button type="submit" class="search-button">
                    <i class="fas fa-arrow-right"></i>
                </button>
                
                <!-- Hidden sort fields to preserve sorting when searching -->
                <?php if (isset($_GET['sort'])): ?>
                    <input type="hidden" name="sort" value="<?= htmlspecialchars($sortField) ?>">
                    <input type="hidden" name="direction" value="<?= htmlspecialchars($sortDirection) ?>">
                <?php endif; ?>
            </form>
        </div>
        
        <div>
            <a href="addReservation.php" class="btn btn-add">
                <i class="fas fa-plus"></i> Nouvelle Réservation
            </a>
            
            <?php if (!empty($searchQuery) || $sortField != 'id_commande' || $sortDirection != 'DESC'): ?>
                <a href="reservation.php" class="btn btn-reset">
                    <i class="fas fa-times"></i> Réinitialiser
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (!empty($searchQuery)): ?>
        <p class="results-count">
            <?= count($commandes) ?> résultat(s) pour "<?= htmlspecialchars($searchQuery) ?>"
        </p>
    <?php endif; ?>
    
    <div class="sort-options">
    <div>
        <div class="sort-header" onclick="window.location='<?= getSortUrl('id_commande', $sortField, $sortDirection) ?>'">
            <span>N° Réservation</span> <?= getSortIcon('id_commande', $sortField, $sortDirection) ?>
        </div>
    </div>
    <div>
        <div class="sort-header" onclick="window.location='<?= getSortUrl('date_commande', $sortField, $sortDirection) ?>'">
            <span>Date</span> <?= getSortIcon('date_commande', $sortField, $sortDirection) ?>
        </div>
    </div>
    <div>
        <div class="sort-header" onclick="window.location='<?= getSortUrl('montant_total', $sortField, $sortDirection) ?>'">
            <span>Montant</span> <?= getSortIcon('montant_total', $sortField, $sortDirection) ?>
        </div>
    </div>
    <div>
        <div class="sort-header" onclick="window.location='<?= getSortUrl('statut_paiement', $sortField, $sortDirection) ?>'">
            <span>Statut</span> <?= getSortIcon('statut_paiement', $sortField, $sortDirection) ?>
        </div>
    </div>
</div>
    
    <div class="reservations-list">
        <?php if (empty($commandes)): ?>
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <p>Aucune réservation trouvée</p>
            </div>
        <?php else: ?>
            <?php foreach ($commandes as $commande): ?>
                <div class="reservation-card">
                    <div class="reservation-header">
                        <span class="reservation-id">Réservation #<?= htmlspecialchars($commande['id_commande']) ?></span>
                        <span class="reservation-status status-<?= str_replace(' ', '-', strtolower(htmlspecialchars($commande['statut_paiement']))) ?>">
                            <?= htmlspecialchars(ucfirst($commande['statut_paiement'])) ?>
                        </span>
                    </div>
                    
                    <div class="reservation-details">
                        <div>
                            <strong>Client:</strong> 
                            <?php 
                                // Vérifier si les clés existent et les afficher ou afficher un message par défaut
                                $prenom = isset($commande['prenom']) ? htmlspecialchars($commande['prenom']) : '';
                                $nom = isset($commande['nom']) ? htmlspecialchars($commande['nom']) : 'Client';
                                echo $prenom . ' ' . $nom;
                            ?>
                            <br>
                            <strong>Trajet:</strong> 
                            <div class="route">
                                <span>
                                    <?php echo isset($commande['depart']) ? htmlspecialchars($commande['depart']) : 'Départ'; ?>
                                </span>
                                <span class="route-separator">→</span>
                                <span>
                                    <?php echo isset($commande['arrivee']) ? htmlspecialchars($commande['arrivee']) : 'Arrivée'; ?>
                                </span>
                            </div>
                            <strong>Places réservées:</strong> 
                            <span class="badge price-badge">
                                <?php echo isset($commande['nb_places_reservees']) ? htmlspecialchars($commande['nb_places_reservees']) : '1'; ?>
                            </span>
                        </div>
                        <div>
                            <strong>Date réservation:</strong> <?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?><br>
                            <strong>Montant total:</strong> 
                            <span style="font-weight: 600; color: var(--primary-color);">
                                <?= htmlspecialchars(number_format($commande['montant_total'], 2)) ?> €
                            </span>
                        </div>
                    </div>
                    
                    <div class="reservation-actions">
                        <a href="editReservation.php?id=<?= $commande['id_commande'] ?>" class="btn btn-edit">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="reservation.php?delete_id=<?= $commande['id_commande'] ?><?= !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '' ?><?= isset($_GET['sort']) ? '&sort=' . urlencode($sortField) . '&direction=' . urlencode($sortDirection) : '' ?>" class="btn btn-delete" 
                           onclick="return confirm('Confirmer la suppression de cette réservation?')">
                           <i class="fas fa-trash-alt"></i> Supprimer
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    // Theme synchronization script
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
</body>
</html>
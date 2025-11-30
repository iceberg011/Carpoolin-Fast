<?php
include_once '../Controller/OffreC.php';

$oc = new OffreC();
$liste = $oc->ListeOffres();

// Gestion de la suppression
if (isset($_GET['id'])) {
    $ido = $_GET['id'];
    $oc->RemoveOffre($ido);
    header("Location: ListeOffres.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Offres</title>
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
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            gap: 20px;
        }

        .search-box {
            flex: 1;
            max-width: 400px;
        }

        .search-box input {
            width: 100%;
            padding: 10px 16px;
            border: 1px solid var(--accent-color);
            border-radius: var(--border-radius-sm);
            font-size: 0.95rem;
            color: var(--text-primary);
            background-color: white;
            transition: all var(--transition-speed);
        }

        [data-theme="dark"] .search-box input {
            background-color: var(--secondary-color);
            border-color: var(--accent-hover);
            color: var(--text-primary);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
        }

        .sort-box select {
            padding: 10px 16px;
            border: 1px solid var(--accent-color);
            border-radius: var(--border-radius-sm);
            font-size: 0.95rem;
            color: var(--text-primary);
            background-color: white;
            cursor: pointer;
            transition: all var(--transition-speed);
        }

        [data-theme="dark"] .sort-box select {
            background-color: var(--secondary-color);
            border-color: var(--accent-hover);
            color: var(--text-primary);
        }

        .sort-box select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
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

        .button-group {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .button {
            padding: 8px 16px;
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all var(--transition-speed);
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

        .add-button, .promotions-button {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 2px 6px rgba(46, 125, 50, 0.3);
        }

        .add-button:hover, .promotions-button:hover {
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

        .button-container {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin: 24px auto;
            padding: 0 24px;
        }

        .no-results {
            text-align: center;
            padding: 20px;
            color: var(--text-secondary);
            font-size: 1rem;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background-color: var(--light-color);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 24px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            animation: slideIn 0.3s ease-out;
        }

        [data-theme="dark"] .modal-content {
            background-color: var(--secondary-color);
        }

        .modal-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--text-primary);
            margin-bottom: 16px;
        }

        .modal-content p {
            color: var(--text-secondary);
            font-size: 14px;
            margin-bottom: 24px;
        }

        .modal-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .modal-button {
            padding: 10px 20px;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: all var(--transition-speed);
            border: none;
            min-width: 100px;
        }

        .modal-button.confirm {
            background-color: var(--danger-color);
            color: white;
            box-shadow: 0 2px 6px rgba(244, 67, 54, 0.3);
        }

        .modal-button.confirm:hover {
            background-color: #e53935;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(244, 67, 54, 0.4);
        }

        .modal-button.cancel {
            background-color: var(--secondary-color);
            color: white;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        }

        [data-theme="dark"] .modal-button.cancel {
            background-color: var(--light-color);
            color: var(--text-primary);
        }

        .modal-button.cancel:hover {
            background-color: #333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        [data-theme="dark"] .modal-button.cancel:hover {
            background-color: #ddd;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            body {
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
                flex-direction: column;
                align-items: stretch;
                padding: 16px;
            }

            .search-box, .sort-box {
                max-width: 100%;
            }

            .table-container {
                padding: 0 16px 16px;
            }

            th, td {
                padding: 12px 8px;
                font-size: 0.9rem;
            }

            .button-container {
                flex-direction: column;
                gap: 12px;
                padding: 0 16px;
            }

            .button {
                padding: 8px 12px;
                font-size: 12px;
                min-width: 70px;
            }

            .modal-content {
                padding: 16px;
            }

            .modal-content h2 {
                font-size: 1.3rem;
            }

            .modal-content p {
                font-size: 13px;
            }

            .modal-button {
                padding: 8px 16px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Liste des Offres</h1>
        </div>
        <div class="filter-container">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Rechercher par ID..." aria-label="Rechercher une offre par ID">
            </div>
            <div class="sort-box">
                <select id="sortSelect" aria-label="Trier les offres">
                    <option value="date_desc">Date début (décroissante)</option>
                    <option value="date_asc">Date début (croissante)</option>
                    <option value="points_desc">Points (décroissant)</option>
                    <option value="points_asc">Points (croissant)</option>
                </select>
            </div>
        </div>
        <div class="table-container">
            <?php if (empty($liste)): ?>
                <p class="no-results">Aucune offre trouvée.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Partenaire</th>
                            <th>Points</th>
                            <th>Description</th>
                            <th>Date Début</th>
                            <th>Date Fin</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="offerTable">
                        <?php foreach ($liste as $offre) { ?>
                            <tr data-date="<?= htmlspecialchars($offre['date_debut'] ?? '1970-01-01') ?>" 
                                data-points="<?= htmlspecialchars($offre['nbre_point'] ?? '0') ?>">
                                <td><?= htmlspecialchars($offre['id_offre'] ?? '') ?></td>
                                <td><?= htmlspecialchars($offre['id_partenaire'] ?? '') ?></td>
                                <td><?= htmlspecialchars($offre['nbre_point'] ?? '') ?></td>
                                <td><?= htmlspecialchars($offre['description'] ?? '') ?></td>
                                <td><?= date('d/m/Y', strtotime($offre['date_debut'] ?? '1970-01-01')) ?></td>
                                <td><?= date('d/m/Y', strtotime($offre['date_fin'] ?? '1970-01-01')) ?></td>
                                <td><?= ucfirst(htmlspecialchars($offre['type_offre'] ?? '')) ?></td>
                                <td>
                                    <div class="button-group">
                                        <a href="ModifierOffre.php?id=<?= htmlspecialchars($offre['id_offre']) ?>" 
                                           class="button edit-button" 
                                           aria-label="Modifier l'offre">
                                            <i class="fas fa-edit"></i> Modifier
                                        </a>
                                        <button class="button delete-button delete-btn" 
                                                data-id="<?= htmlspecialchars($offre['id_offre']) ?>" 
                                                data-description="<?= htmlspecialchars($offre['description'] ?? '') ?>" 
                                                aria-label="Supprimer l'offre">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="button-container">
        <a href="AddOffre.php" class="button add-button">
            <i class="fas fa-plus"></i> Ajouter une offre
        </a>
        <a href="PromotionsActives.php" class="button promotions-button">
            <i class="fas fa-star"></i> Voir les promotions actives
        </a>
    </div>

    <!-- Modal for deletion confirmation -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <h2>Confirmer la suppression</h2>
            <p id="modalMessage">Êtes-vous sûr de vouloir supprimer l'offre "<span id="offerDescription"></span>" ? Cette action est irréversible.</p>
            <div class="modal-buttons">
                <button class="modal-button cancel" id="cancelDelete">Annuler</button>
                <button class="modal-button confirm" id="confirmDelete">Supprimer</button>
            </div>
        </div>
    </div>

    <script>
        // Modal handling
        const modal = document.getElementById('deleteModal');
        const confirmDeleteBtn = document.getElementById('confirmDelete');
        const cancelDeleteBtn = document.getElementById('cancelDelete');
        const offerDescriptionSpan = document.getElementById('offerDescription');
        let deleteUrl = '';

        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const offerId = this.getAttribute('data-id');
                const offerDescription = this.getAttribute('data-description');
                deleteUrl = `ListeOffres.php?id=${offerId}`;
                offerDescriptionSpan.textContent = offerDescription.length > 50 ? offerDescription.substring(0, 47) + '...' : offerDescription;
                modal.style.display = 'flex';
            });
        });

        // Confirm deletion
        confirmDeleteBtn.addEventListener('click', function () {
            if (deleteUrl) {
                window.location.href = deleteUrl;
            }
        });

        // Cancel deletion
        cancelDeleteBtn.addEventListener('click', function () {
            modal.style.display = 'none';
            deleteUrl = '';
            offerDescriptionSpan.textContent = '';
        });

        // Close modal when clicking outside
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                modal.style.display = 'none';
                deleteUrl = '';
                offerDescriptionSpan.textContent = '';
            }
        });

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const tableBody = document.getElementById('offerTable');
        const tableRows = document.querySelectorAll('#offerTable tr');

        searchInput.addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            tableRows.forEach(row => {
                const id = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                row.style.display = id.includes(searchTerm) ? '' : 'none';
            });
        });

        // Sort functionality
        const sortSelect = document.getElementById('sortSelect');
        sortSelect.addEventListener('change', function () {
            const sortOrder = this.value;
            const rows = Array.from(tableBody.querySelectorAll('tr'));

            rows.sort((a, b) => {
                if (sortOrder === 'date_asc' || sortOrder === 'date_desc') {
                    const dateA = new Date(a.getAttribute('data-date'));
                    const dateB = new Date(b.getAttribute('data-date'));
                    return sortOrder === 'date_asc' ? dateA - dateB : dateB - dateA;
                } else {
                    const pointsA = parseFloat(a.getAttribute('data-points')) || 0;
                    const pointsB = parseFloat(b.getAttribute('data-points')) || 0;
                    return sortOrder === 'points_asc' ? pointsA - pointsB : pointsB - pointsA;
                }
            });

            // Clear and re-append sorted rows
            tableBody.innerHTML = '';
            rows.forEach(row => tableBody.appendChild(row));
        });

        // Add focus styling for accessibility
        document.querySelectorAll('.button, .modal-button, #searchInput, #sortSelect').forEach(el => {
            el.addEventListener('focus', () => {
                el.style.boxShadow = '0 0 0 3px rgba(46, 125, 50, 0.3)';
            });
            el.addEventListener('blur', () => {
                el.style.boxShadow = el.classList.contains('button') ? '0 2px 4px rgba(0, 0, 0, 0.1)' : 'none';
            });
        });

        // Dark mode integration
        window.addEventListener('message', function (event) {
            if (event.data.type === 'themeChange') {
                const theme = event.data.theme;
                document.documentElement.setAttribute('data-theme', theme);
            }
        });

        // Request initial theme from parent on load
        window.addEventListener('load', function () {
            window.parent.postMessage({ type: 'getTheme' }, '*');
        });
    </script>
</body>
</html>
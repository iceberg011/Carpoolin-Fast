<?php
include_once '../Controller/PartenaireC.php';

$pc = new PartenaireC();
$liste = $pc->ListePartenaire();

if (isset($_GET['id'])) {
    $idp = $_GET['id'];
    $pc->RemovePartenaire($idp);
    header("Location: ListePartenaires.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Partenaires</title>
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

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: capitalize;
        }

        .status-active {
            background-color: rgba(76, 175, 80, 0.1);
            color: var(--success-color);
            border: 1px solid var(--success-color);
        }

        .status-inactive {
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger-color);
            border: 1px solid var(--danger-color);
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
            margin-right: 6px;
            font-size: 12px;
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

        .add-button {
            display: block;
            margin: 24px auto;
            padding: 12px 24px;
            background-color: var(--primary-color);
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            font-size: 0.95rem;
            transition: all var(--transition-speed);
            box-shadow: 0 2px 6px rgba(46, 125, 50, 0.3);
            width: fit-content;
        }

        .add-button:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.4);
        }

        .add-button i {
            margin-right: 6px;
            font-size: 12px;
        }

        .no-results {
            text-align: center;
            padding: 20px;
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .logo-img {
            max-width: 80px;
            max-height: 40px;
            object-fit: contain;
            vertical-align: middle;
        }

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
                font-size: 14px;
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

            .button {
                padding: 8px 12px;
                font-size: 12px;
                min-width: 70px;
            }

            .add-button {
                padding: 10px 20px;
                font-size: 0.9rem;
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

            .logo-img {
                max-width: 60px;
                max-height: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Liste des Partenaires</h1>
        </div>
        <div class="filter-container">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Rechercher par nom..." aria-label="Rechercher un partenaire par nom">
            </div>
            <div class="sort-box">
                <select id="sortSelect" aria-label="Trier les partenaires par date">
                    <option value="date_desc">Date décroissante</option>
                    <option value="date_asc">Date croissante</option>
                </select>
            </div>
        </div>
        <div class="table-container">
            <?php if (empty($liste)): ?>
                <p class="no-results">Aucun partenaire trouvé.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Secteur d'activité</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Date de création</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="partnerTable">
                        <?php foreach ($liste as $partenaire) { ?>
                            <tr data-date="<?= htmlspecialchars($partenaire['date_creation']); ?>">
                                <td>
                                    <img src="<?= htmlspecialchars($partenaire['logo'] ?? 'assets/img/placeholder_logo.png'); ?>" 
                                         alt="Logo de <?= htmlspecialchars($partenaire['nom'] ?? 'Partenaire'); ?>" 
                                         class="logo-img">
                                </td>
                                <td><?= htmlspecialchars($partenaire['id_partenaire']); ?></td>
                                <td><?= htmlspecialchars($partenaire['nom'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($partenaire['secteur_activite'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($partenaire['contact_principal'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($partenaire['email'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($partenaire['telephone'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($partenaire['date_creation'] ?? ''); ?></td>
                                <td>
                                    <span class="status status-<?= $partenaire['statut'] === 'actif' ? 'active' : 'inactive' ?>">
                                        <?= htmlspecialchars($partenaire['statut'] ?? ''); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="button-group">
                                        <a href="Modifier.php?id=<?= htmlspecialchars($partenaire['id_partenaire']); ?>" 
                                           class="button edit-button" 
                                           aria-label="Modifier le partenaire">
                                            <i>✏</i> Modifier
                                        </a>
                                        <button class="button delete-button delete-btn" 
                                                data-id="<?= htmlspecialchars($partenaire['id_partenaire']); ?>" 
                                                data-nom="<?= htmlspecialchars($partenaire['nom'] ?? ''); ?>" 
                                                aria-label="Supprimer le partenaire">
                                            <i>🗑</i> Supprimer
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <a href="Add.php" class="add-button">
            <i>+</i> Ajouter un partenaire
        </a>
    </div>

    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <h2>Confirmer la suppression</h2>
            <p id="modalMessage">Êtes-vous sûr de vouloir supprimer le partenaire "<span id="partnerName"></span>" ? Cette action est irréversible.</p>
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
        const partnerNameSpan = document.getElementById('partnerName');
        let deleteUrl = '';

        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const partnerId = this.getAttribute('data-id');
                const partnerNom = this.getAttribute('data-nom');
                deleteUrl = `ListePartenaires.php?id=${partnerId}`;
                partnerNameSpan.textContent = partnerNom;
                modal.style.display = 'flex';
            });
        });

        confirmDeleteBtn.addEventListener('click', function () {
            if (deleteUrl) {
                window.location.href = deleteUrl;
            }
        });

        cancelDeleteBtn.addEventListener('click', function () {
            modal.style.display = 'none';
            deleteUrl = '';
            partnerNameSpan.textContent = '';
        });

        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                modal.style.display = 'none';
                deleteUrl = '';
                partnerNameSpan.textContent = '';
            }
        });

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const tableBody = document.getElementById('partnerTable');
        const tableRows = document.querySelectorAll('#partnerTable tr');

        searchInput.addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            tableRows.forEach(row => {
                const nom = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                row.style.display = nom.includes(searchTerm) ? '' : 'none';
            });
        });

        // Sort functionality
        const sortSelect = document.getElementById('sortSelect');
        sortSelect.addEventListener('change', function () {
            const sortOrder = this.value;
            const rows = Array.from(tableBody.querySelectorAll('tr'));
            
            rows.sort((a, b) => {
                const dateA = new Date(a.getAttribute('data-date'));
                const dateB = new Date(b.getAttribute('data-date'));
                return sortOrder === 'date_asc' ? dateA - dateB : dateB - dateA;
            });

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

        // Request initial theme from parent on load
        window.addEventListener('load', function () {
            document.documentElement.setAttribute('data-theme', 'light');
            window.parent.postMessage({ type: 'getTheme' }, '*');
        });
    </script>
</body>
</html>
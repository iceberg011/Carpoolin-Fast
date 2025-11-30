<?php
include 'dashboard/assets/php/offre/config.php';
$db = config::getConnexion();
$partenaires = $db->query("SELECT * FROM partenaire")->fetchAll(PDO::FETCH_ASSOC);

// Base URL for logo paths (XAMPP localhost)
$base_url = 'http://localhost/carpooler%20integration';
$logo_base_path = $base_url . '/uploads_offre/logos/';

// Server path for file existence check
$server_logo_path = 'C:/xampp/htdocs/carpooler integration/uploads_offre/logos/';

// Debug missing logos
$debug_log = 'debug_logos.txt';
foreach ($partenaires as $p) {
    if (!empty($p['logo']) && !file_exists($server_logo_path . basename($p['logo']))) {
        file_put_contents($debug_log, "Missing logo: {$p['logo']} (Expected: {$server_logo_path}" . basename($p['logo']) . ")\n", FILE_APPEND);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Nos Partenaires</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="HandheldFriendly" content="true">
    <meta content="IE=edge" http-equiv="X-UA-Compatible">
    <link rel="stylesheet" href="assets/css/uikit.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        :root {
            --primary-color: #00cc00;
            --primary-hover: #009900;
            --secondary-color: #4b5563;
            --accent-color: rgb(30, 213, 97);
            --accent-hover: rgb(17, 226, 108);
            --light-color: #ffffff;
            --dark-color: #1e293b;
            --text-primary: #1e293b;
            --text-secondary: #4b5563;
            --success-color: rgb(12, 234, 97);
            --danger-color: #e53935;
            --warning-color: #f59e0b;
            --shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            --border-radius: 12px;
        }

        [data-theme="dark"] {
            --primary-color: #33cc33;
            --primary-hover: #00cc00;
            --secondary-color: #1f2937;
            --accent-color: rgb(50, 233, 117);
            --accent-hover: rgb(37, 246, 128);
            --light-color: #1e293b;
            --dark-color: #f3f4f6;
            --text-primary: #f3f4f6;
            --text-secondary: #9ca3af;
            --success-color: rgb(32, 254, 117);
            --danger-color: #f87171;
            --warning-color: #fbbf24;
            --shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        body {
            background: var(--light-color);
            font-family: 'Inter', sans-serif;
            color: var(--text-primary);
            line-height: 1.6;
        }

        .partner-card {
            background: var(--light-color);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            position: relative;
            padding: 20px;
        }

        [data-theme="dark"] .partner-card {
            background: var(--secondary-color);
        }

        .partner-logo-container {
            text-align: center;
            margin-bottom: 20px;
            width: 100px;
            height: 100px;
            margin-left: auto;
            margin-right: auto;
        }

        .partner-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.95);
            padding: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        [data-theme="dark"] .partner-logo {
            background: rgba(30, 41, 59, 0.95);
        }

        .partner-card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0 0 15px;
            text-align: center;
        }

        .partner-card-body {
            padding: 0;
        }

        .partner-info {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            font-size: 1rem;
            color: var(--text-secondary);
        }

        .partner-info i {
            margin-right: 12px;
            color: var(--success-color);
            font-size: 1.2rem;
        }

        .partner-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--success-color);
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .partner-badge-inactive {
            background: var(--text-secondary);
        }

        .page-header {
            background: var(--light-color);
            box-shadow: var(--shadow);
            padding: 15px 0;
        }

        [data-theme="dark"] .page-header {
            background: var(--secondary-color);
        }

        .page-footer {
            background: var(--secondary-color);
            color: var(--text-primary);
            padding: 40px 0;
            margin-top: 60px;
        }

        .footer-links a {
            color: var(--text-secondary);
            margin: 0 10px;
            font-size: 0.9rem;
        }

        .footer-links a:hover {
            color: var(--text-primary);
        }

        .filter-buttons {
            margin: 40px 0;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .filter-buttons .uk-button {
            border-radius: 6px;
            font-weight: 500;
            padding: 8px 20px;
            font-size: 1rem;
        }

        .filter-buttons .uk-button-primary {
            background: var(--primary-color);
            color: #ffffff;
        }

        .filter-buttons .uk-button-primary:hover {
            background: var(--primary-hover);
        }

        .filter-buttons .uk-button-secondary {
            background: var(--text-secondary);
            color: #ffffff;
        }

        .filter-buttons .uk-button-secondary:hover {
            background: var(--secondary-color);
        }

        .uk-heading-primary {
            font-weight: 600;
            font-size: 2.2rem;
            color: var(--text-primary);
            margin-bottom: 20px;
        }

        .uk-text-lead {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 30px;
        }

        .uk-grid {
            margin-top: 50px;
        }

        .uk-grid > * {
            padding-left: 20px;
            padding-right: 20px;
        }

        @media (max-width: 960px) {
            .partner-card {
                padding: 15px;
            }

            .partner-logo-container {
                width: 80px;
                height: 80px;
            }

            .partner-card-title {
                font-size: 1.3rem;
            }

            .partner-info {
                font-size: 0.9rem;
            }

            .uk-heading-primary {
                font-size: 1.8rem;
            }

            .uk-text-lead {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 640px) {
            .partner-card {
                padding: 12px;
            }

            .partner-logo-container {
                width: 60px;
                height: 60px;
            }

            .partner-card-title {
                font-size: 1.1rem;
            }

            .partner-info {
                font-size: 0.85rem;
            }

            .partner-info i {
                font-size: 1rem;
            }

            .filter-buttons {
                flex-direction: column;
                align-items: center;
                gap: 10px;
            }

            .filter-buttons .uk-button {
                width: 100%;
                max-width: 200px;
            }

            .uk-heading-primary {
                font-size: 1.5rem;
            }

            .uk-text-lead {
                font-size: 1rem;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="page-search page-search--result">
<div class="page-wrapper">
    <header class="page-header page-header--search">
        <div class="uk-container uk-container-expand">
            <div class="page-header__inner">
                <div class="page-header__logo">
                    <div class="logo"><a class="logo__link" href="index.html"><img class="logo__img" src="assets/img/logo.png" alt="Logo"></a></div>
                </div>
                <div class="page-header__menu">
                </div>
                <div class="page-header__btn">
                    <a class="uk-button uk-button-danger" href="#offcanvas" data-uk-toggle data-uk-icon="menu"></a>
                </div>
            </div>
        </div>
    </header>

    <main class="page-main">
        <div class="uk-container uk-margin-top">
            <h1 class="uk-heading-primary uk-text-center">Nos Partenaires</h1>
            <div class="uk-text-center uk-margin-bottom">
                <p class="uk-text-lead">Découvrez nos partenaires qui soutiennent et enrichissent notre plateforme.</p>
            </div>

            <div class="filter-buttons">
                <button class="uk-button uk-button-primary" data-filter="all">Tous</button>
                <button class="uk-button uk-button-primary" data-filter="actif">Actifs</button>
                <button class="uk-button uk-button-secondary" data-filter="inactif">Inactifs</button>
            </div>

            <?php if (count($partenaires) > 0): ?>
                <div class="uk-grid uk-child-width-1-1@s uk-child-width-1-2@m uk-child-width-1-3@l" data-uk-grid id="partner-grid">
                    <?php foreach ($partenaires as $p): ?>
                        <div data-status="<?= htmlspecialchars($p['statut']) ?>">
                            <div class="uk-card partner-card">
                                <div class="partner-logo-container">
                                    <?php if (!empty($p['logo']) && file_exists($server_logo_path . basename($p['logo']))): ?>
                                        <img src="<?= htmlspecialchars($logo_base_path . basename($p['logo'])) ?>" 
                                             alt="Logo de <?= htmlspecialchars($p['nom']) ?>" 
                                             class="partner-logo">
                                    <?php endif; ?>
                                </div>
                                <h3 class="partner-card-title"><?= htmlspecialchars($p['nom']) ?></h3>
                                <div class="partner-card-body">
                                    <div class="partner-info"><i class="fas fa-briefcase"></i> <?= htmlspecialchars($p['secteur_activite']) ?></div>
                                    <div class="partner-info"><i class="fas fa-user"></i> <?= htmlspecialchars($p['contact_principal']) ?></div>
                                    <div class="partner-info"><i class="fas fa-envelope"></i> <?= htmlspecialchars($p['email']) ?></div>
                                </div>
                                <span class="partner-badge <?= $p['statut'] == 'actif' ? '' : 'partner-badge-inactive' ?>">
                                    <?= ucfirst($p['statut']) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="uk-alert uk-alert-warning" uk-alert>
                    <p>Aucun partenaire disponible pour le moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="page-footer">
        <div class="uk-container">
            <div class="page-footer__inner">
                <div class="page-footer__copy">© <?= date('Y') ?> Tous droits réservés.</div>
                <div class="footer-links uk-margin-top">
                    <a href="#">À propos</a>
                    <a href="#">Conditions d'utilisation</a>
                    <a href="#">Politique de confidentialité</a>
                    <a href="#">Contact</a>
                </div>
            </div>
            <div class="uk-text-center uk-margin-top">
                <p>Nos partenaires jouent un rôle essentiel dans le succès de notre plateforme. Grâce à leur contribution, de nombreuses offres exclusives sont proposées à nos utilisateurs, renforçant ainsi l’expérience de covoiturage et favorisant des collaborations durables.</p>
            </div>
        </div>
    </footer>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/uikit.min.js"></script>
<script src="assets/js/uikit-icons.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-buttons .uk-button');
        const partnerCards = document.querySelectorAll('#partner-grid > div');

        // Debounce filter to prevent rapid toggling
        let filterTimeout;
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(() => {
                    const filter = this.getAttribute('data-filter');
                    partnerCards.forEach(card => {
                        const status = card.getAttribute('data-status');
                        if (filter === 'all' || status === filter) {
                            card.style.display = 'block';
                            setTimeout(() => { card.style.opacity = '1'; }, 10);
                        } else {
                            card.style.opacity = '0';
                            setTimeout(() => { card.style.display = 'none'; }, 300);
                        }
                    });
                    filterButtons.forEach(btn => btn.classList.remove('uk-button-primary', 'uk-button-secondary'));
                    this.classList.add(filter === 'inactif' ? 'uk-button-secondary' : 'uk-button-primary');
                }, 150);
            });
        });
    });
</script>
</body>
</html>
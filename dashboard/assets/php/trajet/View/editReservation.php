<?php
include_once "../Controller/CommandeC.php";
include_once "../Controller/TrajetC.php";
include_once "../Model/Commande.php";

$commandeC = new CommandeC();
$trajetC = new TrajetC();

// Vérification de l'ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: reservation.php?error=invalid_id");
    exit();
}

$id_commande = (int)$_GET['id'];

// Vérification de l'existence de la commande
$commandeData = $commandeC->getCommande($id_commande);
if (!$commandeData) {
    header("Location: reservation.php?error=commande_not_found");
    exit();
}

// Récupération des trajets disponibles
$trajets = $trajetC->ListeTrajets();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $commande = new Commande(
            $_POST['id_trajet'],
            $_POST['id_utilisateur'],
            $_POST['nb_places_reservees'],
            $_POST['statut_paiement']
        );
        $commande->setIdCommande($id_commande);
        
        $result = $commandeC->updateCommande($id_commande, $commande);
        
        if ($result['success']) {
            header("Location: reservation.php?success=update_ok");
            exit();
        } else {
            $error = $result['message'];
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Réservation</title>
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

        // Contrôle de saisie du formulaire
        function validateForm() {
            // Récupération des champs
            const idTrajet = document.getElementById('id_trajet');
            const idUtilisateur = document.getElementById('id_utilisateur');
            const nbPlaces = document.getElementById('nb_places_reservees');
            const statutPaiement = document.getElementById('statut_paiement');
            
            // Validation du trajet
            if (idTrajet.value === '') {
                showError(idTrajet, 'Veuillez sélectionner un trajet');
                return false;
            } else {
                clearError(idTrajet);
            }
            
            // Validation de l'ID utilisateur
            if (idUtilisateur.value === '') {
                showError(idUtilisateur, 'Veuillez saisir un ID utilisateur');
                return false;
            } else if (!/^\d+$/.test(idUtilisateur.value)) {
                showError(idUtilisateur, 'L\'ID utilisateur doit être un nombre');
                return false;
            } else {
                clearError(idUtilisateur);
            }
            
            // Validation du nombre de places
            if (nbPlaces.value === '') {
                showError(nbPlaces, 'Veuillez saisir le nombre de places');
                return false;
            } else if (!/^\d+$/.test(nbPlaces.value)) {
                showError(nbPlaces, 'Le nombre de places doit être un nombre entier');
                return false;
            } else if (parseInt(nbPlaces.value) <= 0) {
                showError(nbPlaces, 'Le nombre de places doit être supérieur à 0');
                return false;
            } else {
                clearError(nbPlaces);
            }
            
            // Validation du statut de paiement
            if (statutPaiement.value === '') {
                showError(statutPaiement, 'Veuillez sélectionner un statut de paiement');
                return false;
            } else {
                clearError(statutPaiement);
            }
            
            return true;
        }
        
        function showError(input, message) {
            const formGroup = input.closest('.form-group');
            let errorElement = formGroup.querySelector('.error-message');
            
            if (!errorElement) {
                errorElement = document.createElement('div');
                errorElement.className = 'error-message';
                formGroup.appendChild(errorElement);
            }
            
            errorElement.textContent = message;
            input.style.borderColor = 'var(--danger-color)';
        }
        
        function clearError(input) {
            const formGroup = input.closest('.form-group');
            const errorElement = formGroup.querySelector('.error-message');
            
            if (errorElement) {
                errorElement.remove();
            }
            
            input.style.borderColor = 'var(--table-border)';
        }
        
        // Validation en temps réel
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input, select');
            
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });
            });
            
            function validateField(input) {
                if (input.id === 'id_utilisateur') {
                    if (input.value === '') {
                        showError(input, 'Veuillez saisir un ID utilisateur');
                    } else if (!/^\d+$/.test(input.value)) {
                        showError(input, 'L\'ID utilisateur doit être un nombre');
                    } else {
                        clearError(input);
                    }
                } else if (input.id === 'nb_places_reservees') {
                    if (input.value === '') {
                        showError(input, 'Veuillez saisir le nombre de places');
                    } else if (!/^\d+$/.test(input.value)) {
                        showError(input, 'Le nombre de places doit être un nombre entier');
                    } else if (parseInt(input.value) <= 0) {
                        showError(input, 'Le nombre de places doit être supérieur à 0');
                    } else {
                        clearError(input);
                    }
                } else if (input.id === 'id_trajet' || input.id === 'statut_paiement') {
                    if (input.value === '') {
                        showError(input, 'Ce champ est obligatoire');
                    } else {
                        clearError(input);
                    }
                }
            }
        });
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
            max-width: 800px;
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
            font-size: 2rem;
            font-weight: 600;
            letter-spacing: -0.5px;
            line-height: 1.2;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .text-lead {
            font-size: 1rem;
            line-height: 1.7;
            color: rgba(255,255,255,0.9);
            margin-top: 0.5rem;
        }

        /* Form styles */
        .form-container {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-primary);
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="password"],
        input[type="date"],
        input[type="time"],
        select,
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--table-border);
            border-radius: var(--border-radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            background-color: white;
            color: var(--text-primary);
            transition: all var(--transition-speed);
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23212121'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
        }

        [data-theme="dark"] select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23f8f9fa'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        }

        /* Form actions */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--table-border);
        }

        /* Button styles */
        .button {
            padding: 10px 20px;
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 14px;
            min-width: 100px;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .button i {
            margin-right: 8px;
            font-size: 12px;
        }

        .button-secondary {
            background-color: var(--secondary-color);
            color: white;
        }

        .button-secondary:hover {
            background-color: #424242;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .button-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .button-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(46, 125, 50, 0.3);
        }

        /* Messages */
        .message {
            padding: 14px 20px;
            margin: 0 24px 20px;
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

        .error { 
            background-color: rgba(244, 67, 54, 0.15); 
            color: var(--danger-color); 
            border-left-color: var(--danger-color);
        }

        /* Error messages */
        .error-message {
            color: var(--danger-color);
            font-size: 13px;
            margin-top: 6px;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Animation */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Status badges */
        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.5px;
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
            color: #2196f3;
            border: 1px solid #2196f3;
        }

        .status-failed {
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger-color);
            border: 1px solid var(--danger-color);
        }

        /* Route display */
        .route-display {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 8px 0;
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

        /* Dark mode adjustments */
        [data-theme="dark"] .container {
            background-color: var(--secondary-color);
            border-color: rgba(255, 255, 255, 0.1);
        }

        [data-theme="dark"] input,
        [data-theme="dark"] select {
            background-color: #2d2d2d;
            border-color: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
        }

        [data-theme="dark"] .route-from {
            color: white;
        }

        [data-theme="dark"] .route-to::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2366bb6a'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .container {
                max-width: 100%;
            }
            
            .header {
                padding: 16px;
            }
            
            h1 {
                font-size: 1.6rem;
            }
            
            .form-container {
                padding: 16px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 10px;
            }
            
            .button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Modifier Réservation #<?= htmlspecialchars($id_commande) ?></h1>
            <p class="text-lead">Mise à jour des détails de la réservation</p>
        </div>
    </div>
    
    <div class="form-container">
        <?php if (isset($error)): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" onsubmit="return validateForm()">
            <input type="hidden" name="id_commande" value="<?= htmlspecialchars($id_commande) ?>">
            
            <div class="form-group">
                <label for="id_trajet">Trajet:</label>
                <select id="id_trajet" name="id_trajet">
                    <option value="">-- Sélectionnez un trajet --</option>
                    <?php foreach ($trajets as $trajet): ?>
                        <option value="<?= $trajet['id_trajet'] ?>"
                            <?= $trajet['id_trajet'] == $commandeData['id_trajet'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars(
                                $trajet['lieu_depart'] . ' → ' . $trajet['lieu_arrivee'] . 
                                ' (' . date('d/m/Y H:i', strtotime($trajet['date_heure_depart'])) . 
                                ', Places: ' . ($trajet['nb_places_disponibles_max'] - $trajet['nb_places_disponibles']) . 
                                '/' . $trajet['nb_places_disponibles_max'] . 
                                ', Prix: ' . number_format($trajet['prix_par_place'], 2) . '€)'
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="id_utilisateur">ID Utilisateur:</label>
                <input type="number" id="id_utilisateur" name="id_utilisateur" 
                       value="<?= htmlspecialchars($commandeData['id_utilisateur']) ?>">
            </div>
            
            <div class="form-group">
                <label for="nb_places_reservees">Nombre de places:</label>
                <input type="number" id="nb_places_reservees" name="nb_places_reservees" 
                       value="<?= htmlspecialchars($commandeData['nb_places_reservees']) ?>" min="1">
            </div>
            
            <div class="form-group">
                <label for="statut_paiement">Statut paiement:</label>
                <select id="statut_paiement" name="statut_paiement">
                    <option value="">-- Sélectionnez un statut --</option>
                    <option value="en attente" <?= $commandeData['statut_paiement'] == 'en attente' ? 'selected' : '' ?>>En attente</option>
                    <option value="payé" <?= $commandeData['statut_paiement'] == 'payé' ? 'selected' : '' ?>>Payé</option>
                    <option value="remboursé" <?= $commandeData['statut_paiement'] == 'remboursé' ? 'selected' : '' ?>>Remboursé</option>
                    <option value="échoué" <?= $commandeData['statut_paiement'] == 'échoué' ? 'selected' : '' ?>>Échoué</option>
                </select>
            </div>
            
            <div class="form-actions">
                <a href="reservation.php" class="button button-secondary">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="button button-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
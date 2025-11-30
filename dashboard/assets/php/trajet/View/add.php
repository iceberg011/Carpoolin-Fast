<?php
include_once '../config.php';

try {
    $db = config::getConnexion();
    
    $conducteurs = $db->query("
        SELECT c.id_covoitureur, u.nom, u.prenom
        FROM covoitureur c
        JOIN utilisateur u ON c.id_utilisateur = u.id_utilisateur
    ")->fetchAll();

    $vehicules = $db->query("
        SELECT id_vehicule, marque, modele
        FROM vehicule
    ")->fetchAll();
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $db->prepare("
            INSERT INTO trajet (
                lieu_depart, lieu_arrivee, date_heure_depart, 
                date_heure_arrivee_prevue, nb_places_disponibles, 
                prix_par_place, id_conducteur, id_vehicule, statut
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $_POST['lieu_depart'],
            $_POST['lieu_arrivee'],
            $_POST['date_heure_depart'],
            $_POST['date_heure_arrivee_prevue'],
            $_POST['nb_places_disponibles'],
            $_POST['prix_par_place'],
            $_POST['id_conducteur'],
            $_POST['id_vehicule'],
            $_POST['statut']
        ]);
        
        header('Location: list.php?success=Trajet+ajouté+avec+succès');
        exit();
    } catch (Exception $e) {
        $error = "Erreur lors de l'ajout du trajet: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un trajet</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2e7d32;
            --primary-hover: #1b5e20;
            --secondary-color: #ffffff;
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
            --gold-accent: #d4af37;
            --input-bg: #ffffff;
            --input-border: #dddddd;
            --input-text: #212529;
        }

        [data-theme="dark"] {
            --primary-color: #388e3c;
            --primary-hover: #4caf50;
            --secondary-color: #1e1e2f;
            --accent-color: #66bb6a;
            --accent-hover: #81c784;
            --light-color: #1e1e1e;
            --dark-color: #f8f9fa;
            --text-primary: #f8f9fa;
            --text-secondary: #adb5bd;
            --input-bg: #2a2a3d;
            --input-border: #3d3d3d;
            --input-text: #f8f9fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: background-color var(--transition-speed), color var(--transition-speed), border-color var(--transition-speed);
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
            background-color: var(--secondary-color);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 30px;
            border: 1px solid var(--input-border);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }

        h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--gold-accent);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-primary);
        }

        input[type="text"],
        input[type="number"],
        input[type="datetime-local"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--input-border);
            border-radius: var(--border-radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: var(--input-bg);
            color: var(--input-text);
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="datetime-local"]:focus,
        select:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
        }

        .error-message {
            color: var(--danger-color);
            font-size: 0.85rem;
            margin-top: 0.3rem;
            display: none;
        }

        .btn-submit {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: 500;
            border-radius: var(--border-radius-sm);
            cursor: pointer;
            transition: all 0.3s ease;
            display: block;
            width: 100%;
            margin-top: 1.5rem;
            box-shadow: 0 2px 6px rgba(46, 125, 50, 0.3);
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.4);
        }

        .btn-return {
            background-color: var(--secondary-color);
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            padding: 10px 20px;
            font-size: 0.9rem;
            font-weight: 500;
            border-radius: var(--border-radius-sm);
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            margin-bottom: 1.5rem;
            text-decoration: none;
        }

        .btn-return:hover {
            background-color: rgba(46, 125, 50, 0.1);
            transform: translateY(-2px);
        }

        .btn-return i {
            margin-right: 8px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 1.5rem;
        }

        .form-actions .btn-submit {
            margin-top: 0;
            flex: 1;
        }

        .message {
            padding: 12px 16px;
            margin-bottom: 20px;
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

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            h1 {
                font-size: 1.7rem;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="list.php" class="btn-return">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>

        <h1>Ajouter un trajet</h1>

        <?php if (isset($error)): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form id="trajetForm" method="POST" action="add.php">
            <div class="form-group">
                <label for="lieu_depart">Lieu de départ:</label>
                <input type="text" id="lieu_depart" name="lieu_depart">
                <div class="error-message" id="lieu_depart_error"></div>
            </div>

            <div class="form-group">
                <label for="lieu_arrivee">Lieu d'arrivée:</label>
                <input type="text" id="lieu_arrivee" name="lieu_arrivee">
                <div class="error-message" id="lieu_arrivee_error"></div>
            </div>

            <div class="form-group">
                <label for="date_heure_depart">Date et heure de départ:</label>
                <input type="datetime-local" id="date_heure_depart" name="date_heure_depart">
                <div class="error-message" id="date_heure_depart_error"></div>
            </div>

            <div class="form-group">
                <label for="date_heure_arrivee_prevue">Date et heure d'arrivée prévue:</label>
                <input type="datetime-local" id="date_heure_arrivee_prevue" name="date_heure_arrivee_prevue">
                <div class="error-message" id="date_heure_arrivee_prevue_error"></div>
            </div>

            <div class="form-group">
                <label for="nb_places_disponibles">Nombre de places disponibles:</label>
                <input type="number" id="nb_places_disponibles" name="nb_places_disponibles" min="1">
                <div class="error-message" id="nb_places_disponibles_error"></div>
            </div>

            <div class="form-group">
                <label for="prix_par_place">Prix par place (€):</label>
                <input type="number" id="prix_par_place" name="prix_par_place" step="0.01">
                <div class="error-message" id="prix_par_place_error"></div>
            </div>

            <div class="form-group">
                <label for="id_conducteur">Conducteur:</label>
                <select id="id_conducteur" name="id_conducteur">
                    <option value="">-- Choisir un conducteur --</option>
                    <?php foreach ($conducteurs as $conducteur): ?>
                        <option value="<?= $conducteur['id_covoitureur'] ?>">
                            <?= htmlspecialchars($conducteur['prenom'] . ' ' . $conducteur['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="error-message" id="id_conducteur_error"></div>
            </div>

            <div class="form-group">
                <label for="id_vehicule">Véhicule:</label>
                <select id="id_vehicule" name="id_vehicule">
                    <option value="">-- Choisir un véhicule --</option>
                    <?php foreach ($vehicules as $vehicule): ?>
                        <option value="<?= $vehicule['id_vehicule'] ?>">
                            <?= htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="error-message" id="id_vehicule_error"></div>
            </div>

            <div class="form-group">
                <label for="statut">Statut du trajet :</label>
                <select id="statut" name="statut">
                    <option value="">-- Choisir --</option>
                    <option value="disponible">planifié</option>
                    <option value="complet">en cours</option>
                    <option value="complet">terminé</option>
                    <option value="annulé">Annulé</option>
                </select>
                <div class="error-message" id="statut_error"></div>
            </div>

            <div class="form-actions">
                <a href="list.php" class="btn-return">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-plus-circle"></i> Ajouter le trajet
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('trajetForm').addEventListener('submit', function(e) {
        let valid = true;

        const fields = [
            'lieu_depart', 'lieu_arrivee', 'date_heure_depart',
            'date_heure_arrivee_prevue', 'nb_places_disponibles',
            'prix_par_place', 'id_conducteur', 'id_vehicule', 'statut'
        ];

        // Réinitialise les erreurs
        fields.forEach(field => {
            const input = document.getElementById(field);
            const error = document.getElementById(field + '_error');
            input.style.borderColor = '';
            error.style.display = 'none';
            error.textContent = '';
        });

        fields.forEach(field => {
            const input = document.getElementById(field);
            const error = document.getElementById(field + '_error');

            if (!input.value.trim()) {
                error.textContent = 'Ce champ est obligatoire';
                error.style.display = 'block';
                input.style.borderColor = 'var(--danger-color)';
                valid = false;
            }
        });

        // Validation spécifique pour les champs numériques
        const nbPlaces = document.getElementById('nb_places_disponibles');
        if (nbPlaces.value && (parseInt(nbPlaces.value) <= 0 || isNaN(nbPlaces.value))) {
            const error = document.getElementById('nb_places_disponibles_error');
            error.textContent = 'Entrez un nombre valide (> 0)';
            error.style.display = 'block';
            nbPlaces.style.borderColor = 'var(--danger-color)';
            valid = false;
        }

        const prix = document.getElementById('prix_par_place');
        if (prix.value && (parseFloat(prix.value) <= 0 || isNaN(prix.value))) {
            const error = document.getElementById('prix_par_place_error');
            error.textContent = 'Entrez un prix valide (> 0)';
            error.style.display = 'block';
            prix.style.borderColor = 'var(--danger-color)';
            valid = false;
        }

        // Validation des dates : arrivée > départ
        const depart = document.getElementById('date_heure_depart').value;
        const arrivee = document.getElementById('date_heure_arrivee_prevue').value;
        if (depart && arrivee && new Date(depart) >= new Date(arrivee)) {
            const error = document.getElementById('date_heure_arrivee_prevue_error');
            error.textContent = 'La date d’arrivée doit être après celle de départ';
            error.style.display = 'block';
            document.getElementById('date_heure_arrivee_prevue').style.borderColor = 'var(--danger-color)';
            valid = false;
        }

        if (!valid) {
            e.preventDefault(); // Empêche l'envoi si des erreurs sont présentes
        }
    });
        // Synchronisation du thème avec le parent si dans un iframe
        if (window.parent !== window) {
            const syncTheme = () => {
                const parentTheme = window.parent.document.documentElement.getAttribute('data-theme');
                document.documentElement.setAttribute('data-theme', parentTheme || 'light');
            };
            
            // Synchroniser au chargement
            syncTheme();
            
            // Observer les changements de thème dans le parent
            const observer = new MutationObserver(syncTheme);
            observer.observe(window.parent.document.documentElement, {
                attributes: true,
                attributeFilter: ['data-theme']
            });
        } else {
            // Fonctionnement autonome si pas dans un iframe
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        }

        // Validation du formulaire
        document.getElementById('trajetForm').addEventListener('submit', function(e) {
            let valid = true;
            
            const requiredFields = [
                'lieu_depart', 'lieu_arrivee', 'date_heure_depart', 
                'date_heure_arrivee_prevue', 'nb_places_disponibles',
                'prix_par_place', 'id_conducteur', 'id_vehicule', 'statut'
            ];
            
            requiredFields.forEach(field => {
                const element = document.getElementById(field);
                const errorElement = document.getElementById(`${field}_error`);
                
                if (!element.value) {
                    errorElement.textContent = 'Ce champ est obligatoire';
                    errorElement.style.display = 'block';
                    element.style.borderColor = 'var(--danger-color)';
                    valid = false;
                } else {
                    errorElement.style.display = 'none';
                    element.style.borderColor = '';
                }
            });
            
            // Validation supplémentaire pour les dates
            const depart = document.getElementById('date_heure_depart').value;
            const arrivee = document.getElementById('date_heure_arrivee_prevue').value;
            
            if (depart && arrivee && depart >= arrivee) {
                document.getElementById('date_heure_arrivee_prevue_error').textContent = 
                    "L'heure d'arrivée doit être après l'heure de départ";
                document.getElementById('date_heure_arrivee_prevue_error').style.display = 'block';
                document.getElementById('date_heure_arrivee_prevue').style.borderColor = 'var(--danger-color)';
                valid = false;
            }
            
            if (!valid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
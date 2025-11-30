<?php
include_once '../config.php';
include_once '../Model/Trajet.php';
include_once '../Controller/TrajetC.php';

$trajetC = new TrajetC();

// Récupération de l'ID du trajet à modifier
$id_trajet = $_GET['id'] ?? null;
if (!$id_trajet) {
    header("Location: list.php?error=ID manquant");
    exit;
}

// Récupération des infos du trajet
$trajet = $trajetC->recupererTrajet($id_trajet);
if (!$trajet) {
    header("Location: list.php?error=Trajet introuvable");
    exit;
}

$db = config::getConnexion();

// Listes déroulantes
$conducteurs = $db->query("
    SELECT c.id_covoitureur, u.nom, u.prenom
    FROM covoitureur c
    JOIN utilisateur u ON c.id_utilisateur = u.id_utilisateur
")->fetchAll();

$vehicules = $db->query("
    SELECT id_vehicule, marque, modele
    FROM vehicule
")->fetchAll();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'id_conducteur' => $_POST['id_conducteur'],
        'id_vehicule' => $_POST['id_vehicule'],
        'lieu_depart' => $_POST['lieu_depart'],
        'lieu_arrivee' => $_POST['lieu_arrivee'],
        'date_heure_depart' => $_POST['date_heure_depart'],
        'date_heure_arrivee_prevue' => $_POST['date_heure_arrivee_prevue'],
        'nb_places_disponibles' => $_POST['nb_places_disponibles'],
        'prix_par_place' => $_POST['prix_par_place'],
        'statut' => $_POST['statut']
    ];

    if ($trajetC->modifierTrajet($id_trajet, $data)) {
        header("Location: list.php?success=Trajet modifié avec succès");
        exit;
    } else {
        $error = "Erreur lors de la modification du trajet";
    }
}
?>

<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un trajet</title>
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

        .form-group.error input,
        .form-group.error select {
            border-color: var(--danger-color);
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

        <h1>Modifier un trajet</h1>

        <?php if (isset($error)): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form id="trajetForm" method="POST">
            <div class="form-group">
                <label for="lieu_depart">Lieu de départ :</label>
                <input type="text" id="lieu_depart" name="lieu_depart" value="<?= htmlspecialchars($trajet['lieu_depart']) ?>">
                <div class="error-message" id="lieu_depart_error">Ce champ est obligatoire.</div>
            </div>

            <div class="form-group">
                <label for="lieu_arrivee">Lieu d'arrivée :</label>
                <input type="text" id="lieu_arrivee" name="lieu_arrivee" value="<?= htmlspecialchars($trajet['lieu_arrivee']) ?>">
                <div class="error-message" id="lieu_arrivee_error">Ce champ est obligatoire.</div>
            </div>

            <div class="form-group">
                <label for="date_heure_depart">Date et heure de départ :</label>
                <input type="datetime-local" id="date_heure_depart" name="date_heure_depart" 
                    value="<?= date('Y-m-d\TH:i', strtotime($trajet['date_heure_depart'])) ?>">
                <div class="error-message" id="date_heure_depart_error">La date de départ est obligatoire.</div>
            </div>

            <div class="form-group">
                <label for="date_heure_arrivee_prevue">Date et heure d'arrivée prévue :</label>
                <input type="datetime-local" id="date_heure_arrivee_prevue" name="date_heure_arrivee_prevue" 
                    value="<?= date('Y-m-d\TH:i', strtotime($trajet['date_heure_arrivee_prevue'])) ?>">
                <div class="error-message" id="date_heure_arrivee_prevue_error">La date d'arrivée doit être après la date de départ.</div>
            </div>

            <div class="form-group">
                <label for="nb_places_disponibles">Nombre de places disponibles :</label>
                <input type="number" id="nb_places_disponibles" name="nb_places_disponibles" 
                    value="<?= $trajet['nb_places_disponibles'] ?>" min="1">
                <div class="error-message" id="nb_places_disponibles_error">Le nombre de places doit être un entier positif.</div>
            </div>

            <div class="form-group">
                <label for="prix_par_place">Prix par place (€) :</label>
                <input type="number" id="prix_par_place" name="prix_par_place" step="0.01" 
                    value="<?= $trajet['prix_par_place'] ?>">
                <div class="error-message" id="prix_par_place_error">Le prix doit être un nombre positif.</div>
            </div>

            <div class="form-group">
                <label for="id_conducteur">Conducteur :</label>
                <select id="id_conducteur" name="id_conducteur">
                    <option value="">-- Choisir un conducteur --</option>
                    <?php foreach ($conducteurs as $c): ?>
                        <option value="<?= $c['id_covoitureur'] ?>" 
                            <?= $c['id_covoitureur'] == $trajet['id_conducteur'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="error-message" id="id_conducteur_error">Veuillez sélectionner un conducteur.</div>
            </div>

            <div class="form-group">
                <label for="id_vehicule">Véhicule :</label>
                <select id="id_vehicule" name="id_vehicule">
                    <option value="">-- Choisir un véhicule --</option>
                    <?php foreach ($vehicules as $v): ?>
                        <option value="<?= $v['id_vehicule'] ?>" 
                            <?= $v['id_vehicule'] == $trajet['id_vehicule'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($v['marque'] . ' ' . $v['modele']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="error-message" id="id_vehicule_error">Veuillez sélectionner un véhicule.</div>
            </div>

            <div class="form-group">
                <label for="statut">Statut :</label>
                <select id="statut" name="statut">
                    <option value="">-- Choisir --</option>
                    <option value="disponible" <?= $trajet['statut'] == 'disponible' ? 'selected' : '' ?>>Disponible</option>
                    <option value="complet" <?= $trajet['statut'] == 'complet' ? 'selected' : '' ?>>Complet</option>
                    <option value="annulé" <?= $trajet['statut'] == 'annulé' ? 'selected' : '' ?>>Annulé</option>
                </select>
                <div class="error-message" id="statut_error">Veuillez sélectionner un statut.</div>
            </div>

            <div class="form-actions">
                <a href="list.php" class="btn-return">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>

    <script>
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

        document.getElementById('trajetForm').addEventListener('submit', function (event) {
            let isValid = true;

            // Validation Lieu de départ
            const lieuDepart = document.getElementById('lieu_depart');
            const lieuDepartError = document.getElementById('lieu_depart_error');
            if (!lieuDepart.value.trim()) {
                lieuDepart.parentElement.classList.add('error');
                lieuDepartError.style.display = 'block';
                isValid = false;
            } else {
                lieuDepart.parentElement.classList.remove('error');
                lieuDepartError.style.display = 'none';
            }

            // Validation Lieu d'arrivée
            const lieuArrivee = document.getElementById('lieu_arrivee');
            const lieuArriveeError = document.getElementById('lieu_arrivee_error');
            if (!lieuArrivee.value.trim()) {
                lieuArrivee.parentElement.classList.add('error');
                lieuArriveeError.style.display = 'block';
                isValid = false;
            } else {
                lieuArrivee.parentElement.classList.remove('error');
                lieuArriveeError.style.display = 'none';
            }

            // Validation Date et heure de départ
            const dateDepart = document.getElementById('date_heure_depart');
            const dateDepartError = document.getElementById('date_heure_depart_error');
            if (!dateDepart.value) {
                dateDepart.parentElement.classList.add('error');
                dateDepartError.style.display = 'block';
                isValid = false;
            } else {
                dateDepart.parentElement.classList.remove('error');
                dateDepartError.style.display = 'none';
            }

            // Validation Date et heure d'arrivée prévue
            const dateArrivee = document.getElementById('date_heure_arrivee_prevue');
            const dateArriveeError = document.getElementById('date_heure_arrivee_prevue_error');
            if (!dateArrivee.value || new Date(dateArrivee.value) <= new Date(dateDepart.value)) {
                dateArrivee.parentElement.classList.add('error');
                dateArriveeError.style.display = 'block';
                isValid = false;
            } else {
                dateArrivee.parentElement.classList.remove('error');
                dateArriveeError.style.display = 'none';
            }

            // Validation Nombre de places disponibles
            const nbPlaces = document.getElementById('nb_places_disponibles');
            const nbPlacesError = document.getElementById('nb_places_disponibles_error');
            if (!nbPlaces.value || nbPlaces.value <= 0) {
                nbPlaces.parentElement.classList.add('error');
                nbPlacesError.style.display = 'block';
                isValid = false;
            } else {
                nbPlaces.parentElement.classList.remove('error');
                nbPlacesError.style.display = 'none';
            }

            // Validation Prix par place
            const prixPlace = document.getElementById('prix_par_place');
            const prixPlaceError = document.getElementById('prix_par_place_error');
            if (!prixPlace.value || prixPlace.value <= 0) {
                prixPlace.parentElement.classList.add('error');
                prixPlaceError.style.display = 'block';
                isValid = false;
            } else {
                prixPlace.parentElement.classList.remove('error');
                prixPlaceError.style.display = 'none';
            }

            // Validation Conducteur
            const conducteur = document.getElementById('id_conducteur');
            const conducteurError = document.getElementById('id_conducteur_error');
            if (!conducteur.value) {
                conducteur.parentElement.classList.add('error');
                conducteurError.style.display = 'block';
                isValid = false;
            } else {
                conducteur.parentElement.classList.remove('error');
                conducteurError.style.display = 'none';
            }

            // Validation Véhicule
            const vehicule = document.getElementById('id_vehicule');
            const vehiculeError = document.getElementById('id_vehicule_error');
            if (!vehicule.value) {
                vehicule.parentElement.classList.add('error');
                vehiculeError.style.display = 'block';
                isValid = false;
            } else {
                vehicule.parentElement.classList.remove('error');
                vehiculeError.style.display = 'none';
            }

            // Validation Statut
            const statut = document.getElementById('statut');
            const statutError = document.getElementById('statut_error');
            if (!statut.value) {
                statut.parentElement.classList.add('error');
                statutError.style.display = 'block';
                isValid = false;
            } else {
                statut.parentElement.classList.remove('error');
                statutError.style.display = 'none';
            }

            // Empêcher la soumission si des erreurs existent
            if (!isValid) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>
<?php
include_once '../Controller/VehiculeC.php';
include_once '../Controller/UtilisateurC.php';

$vehiculeC = new VehiculeC();
$utilisateurC = new UtilisateurC();
$utilisateurs = $utilisateurC->listeUtilisateurs();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $vehicule = new Vehicule(
            $_POST['marque'],
            $_POST['modele'],
            $_POST['couleur'],
            $_POST['plaque'],
            $_POST['nb_places'],
            $_POST['id_utilisateur']
        );
        
        $result = $vehiculeC->ajouterVehicule($vehicule);
        
        if ($result) {
            $message = "Véhicule ajouté avec succès! ID: " . $result;
            $_POST = [];
        } else {
            $message = "Erreur lors de l'ajout du véhicule";
        }
    } catch (Exception $e) {
        $message = "Erreur: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Véhicule</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles personnalisés -->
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
        <a href="listVehicules.php" class="btn-return">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
        <h1>Ajouter un nouveau véhicule</h1>
        
        <?php if ($message): ?>
            <div class="message <?= strpos($message, 'succès') !== false ? 'success' : 'error' ?>">
                <i class="fas <?= strpos($message, 'succès') !== false ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>
        
        <form id="vehiculeForm" method="POST">
            <div class="form-group">
                <label for="marque">Marque :</label>
                <input type="text" id="marque" name="marque" value="<?= htmlspecialchars($_POST['marque'] ?? '') ?>" >
                <div class="error-message" id="marque_error">Ce champ est obligatoire.</div>
            </div>
            
            <div class="form-group">
                <label for="modele">Modèle :</label>
                <input type="text" id="modele" name="modele" value="<?= htmlspecialchars($_POST['modele'] ?? '') ?>" >
                <div class="error-message" id="modele_error">Ce champ est obligatoire.</div>
            </div>
            
            <div class="form-group">
                <label for="couleur">Couleur :</label>
                <input type="text" id="couleur" name="couleur" value="<?= htmlspecialchars($_POST['couleur'] ?? '') ?>" >
                <div class="error-message" id="couleur_error">Ce champ est obligatoire.</div>
            </div>
            
            <div class="form-group">
                <label for="plaque">Plaque d'immatriculation :</label>
                <input type="text" id="plaque" name="plaque" value="<?= htmlspecialchars($_POST['plaque'] ?? '') ?>" >
                <div class="error-message" id="plaque_error">Ce champ est obligatoire.</div>
            </div>
            
            <div class="form-group">
                <label for="nb_places">Nombre de places :</label>
                <input type="number" id="nb_places" name="nb_places" min="2" max="10" value="<?= htmlspecialchars($_POST['nb_places'] ?? '4') ?>" >
                <div class="error-message" id="nb_places_error">Le nombre de places doit être compris entre 2 et 10.</div>
            </div>
            
            <div class="form-group">
                <label for="id_utilisateur">Propriétaire :</label>
                <select id="id_utilisateur" name="id_utilisateur" >
                    <option value="">-- Choisir un propriétaire --</option>
                    <?php foreach ($utilisateurs as $user): ?>
                        <option value="<?= $user['id_utilisateur'] ?>" 
                            <?= isset($_POST['id_utilisateur']) && $_POST['id_utilisateur'] == $user['id_utilisateur'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="error-message" id="id_utilisateur_error">Veuillez sélectionner un propriétaire.</div>
            </div>
            
            <div class="form-actions">
                <a href="listVehicules.php" class="btn-return">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>

    <!-- Script pour la gestion du thème clair/sombre -->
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

        // Validation du formulaire
        document.getElementById('vehiculeForm').addEventListener('submit', function (event) {
            let isValid = true;

            // Validation Marque
            const marque = document.getElementById('marque');
            const marqueError = document.getElementById('marque_error');
            if (!marque.value.trim()) {
                marque.parentElement.classList.add('error');
                marqueError.style.display = 'block';
                isValid = false;
            } else {
                marque.parentElement.classList.remove('error');
                marqueError.style.display = 'none';
            }

            // Validation Modèle
            const modele = document.getElementById('modele');
            const modeleError = document.getElementById('modele_error');
            if (!modele.value.trim()) {
                modele.parentElement.classList.add('error');
                modeleError.style.display = 'block';
                isValid = false;
            } else {
                modele.parentElement.classList.remove('error');
                modeleError.style.display = 'none';
            }

            // Validation Couleur
            const couleur = document.getElementById('couleur');
            const couleurError = document.getElementById('couleur_error');
            if (!couleur.value.trim()) {
                couleur.parentElement.classList.add('error');
                couleurError.style.display = 'block';
                isValid = false;
            } else {
                couleur.parentElement.classList.remove('error');
                couleurError.style.display = 'none';
            }

            // Validation Plaque
            const plaque = document.getElementById('plaque');
            const plaqueError = document.getElementById('plaque_error');
            if (!plaque.value.trim()) {
                plaque.parentElement.classList.add('error');
                plaqueError.style.display = 'block';
                isValid = false;
            } else {
                plaque.parentElement.classList.remove('error');
                plaqueError.style.display = 'none';
            }

            // Validation Nombre de places
            const nbPlaces = document.getElementById('nb_places');
            const nbPlacesError = document.getElementById('nb_places_error');
            if (!nbPlaces.value || nbPlaces.value < 2 || nbPlaces.value > 10) {
                nbPlaces.parentElement.classList.add('error');
                nbPlacesError.style.display = 'block';
                isValid = false;
            } else {
                nbPlaces.parentElement.classList.remove('error');
                nbPlacesError.style.display = 'none';
            }

            // Validation Propriétaire
            const utilisateur = document.getElementById('id_utilisateur');
            const utilisateurError = document.getElementById('id_utilisateur_error');
            if (!utilisateur.value) {
                utilisateur.parentElement.classList.add('error');
                utilisateurError.style.display = 'block';
                isValid = false;
            } else {
                utilisateur.parentElement.classList.remove('error');
                utilisateurError.style.display = 'none';
            }

            // Empêcher la soumission si des erreurs existent
            if (!isValid) {
                event.preventDefault();
            }
        });
        // Validation du formulaire
    document.getElementById('vehiculeForm').addEventListener('submit', function(event) {
        let isValid = true;
        const errorMessages = {
            marque: "La marque est obligatoire",
            modele: "Le modèle est obligatoire",
            couleur: "La couleur est obligatoire",
            plaque: "La plaque d'immatriculation est obligatoire",
            nb_places: "Le nombre de places doit être entre 2 et 10",
            id_utilisateur: "Veuillez sélectionner un propriétaire"
        };

        // Fonction générique de validation
        function validateField(fieldId, validationFn, errorId, customMessage = null) {
            const field = document.getElementById(fieldId);
            const errorElement = document.getElementById(errorId);
            const parent = field.parentElement;
            
            if (!validationFn(field.value)) {
                parent.classList.add('error');
                errorElement.textContent = customMessage || errorMessages[fieldId];
                errorElement.style.display = 'block';
                isValid = false;
                return false;
            } else {
                parent.classList.remove('error');
                errorElement.style.display = 'none';
                return true;
            }
        }

        // Validation des champs
        isValid &= validateField('marque', value => value.trim() !== '', 'marque_error');
        isValid &= validateField('modele', value => value.trim() !== '', 'modele_error');
        isValid &= validateField('couleur', value => value.trim() !== '', 'couleur_error');
        isValid &= validateField('plaque', value => value.trim() !== '', 'plaque_error');
        isValid &= validateField('nb_places', value => {
            const num = parseInt(value);
            return !isNaN(num) && num >= 2 && num <= 10;
        }, 'nb_places_error');
        isValid &= validateField('id_utilisateur', value => value !== '', 'id_utilisateur_error');

        // Validation supplémentaire pour la plaque d'immatriculation (exemple)
        const plaque = document.getElementById('plaque');
        if (validateField('plaque', value => value.trim() !== '', 'plaque_error')) {
            // Exemple de validation de format de plaque (peut être adapté selon vos besoins)
            const plaqueRegex = /^[A-Za-z0-9\- ]{4,12}$/;
            if (!plaqueRegex.test(plaque.value.trim())) {
                isValid &= validateField('plaque', () => false, 'plaque_error', 
                    "Format de plaque invalide (4-12 caractères alphanumériques)");
            }
        }

        // Empêcher la soumission si des erreurs existent
        if (!isValid) {
            event.preventDefault();
            // Faire défiler jusqu'au premier champ erroné
            const firstError = document.querySelector('.form-group.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    // Validation en temps réel pour améliorer l'UX
    document.querySelectorAll('#vehiculeForm input, #vehiculeForm select').forEach(input => {
        input.addEventListener('blur', function() {
            const fieldId = this.id;
            const errorId = `${fieldId}_error`;
            
            if (fieldId === 'nb_places') {
                validateField(fieldId, value => {
                    const num = parseInt(value);
                    return !isNaN(num) && num >= 2 && num <= 10;
                }, errorId);
            } else if (fieldId === 'plaque') {
                if (this.value.trim() !== '') {
                    const plaqueRegex = /^[A-Za-z0-9\- ]{4,12}$/;
                    validateField(fieldId, () => plaqueRegex.test(this.value.trim()), errorId, 
                        "Format de plaque invalide (4-12 caractères alphanumériques)");
                }
            } else if (fieldId === 'id_utilisateur') {
                validateField(fieldId, value => value !== '', errorId);
            } else {
                validateField(fieldId, value => value.trim() !== '', errorId);
            }
        });
    });

    // Fonction de validation réutilisable
    function validateField(fieldId, validationFn, errorId, customMessage = null) {
        const field = document.getElementById(fieldId);
        const errorElement = document.getElementById(errorId);
        const parent = field.parentElement;
        
        if (!validationFn(field.value)) {
            parent.classList.add('error');
            errorElement.textContent = customMessage || document.getElementById('vehiculeForm').dataset[`${fieldId}Error`] || "Ce champ est invalide";
            errorElement.style.display = 'block';
            return false;
        } else {
            parent.classList.remove('error');
            errorElement.style.display = 'none';
            return true;
        }
    }
    </script>
</body>
</html>
<?php
include_once "../Controller/VehiculeC.php";
include_once "../Model/Vehicule.php";

$vehiculeC = new VehiculeC();

// Vérification de l'ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: listVehicules.php?error=invalid_id");
    exit();
}

$id_vehicule = (int)$_GET['id'];

// Vérification de l'existence du véhicule
$vehiculeData = $vehiculeC->getVehiculeById($id_vehicule);
if (!$vehiculeData) {
    header("Location: listVehicules.php?error=vehicule_not_found");
    exit();
}

// Récupération des utilisateurs via la liste des véhicules
$allVehicules = $vehiculeC->listeVehicules();
$utilisateurs = [];

foreach ($allVehicules as $veh) {
    if (!isset($utilisateurs[$veh['id_utilisateur']])) {
        $utilisateurs[$veh['id_utilisateur']] = [
            'id_utilisateur' => $veh['id_utilisateur'],
            'nom' => $veh['nom'],
            'prenom' => $veh['prenom']
        ];
    }
}
$utilisateurs = array_values($utilisateurs);

// Traitement du formulaire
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
        
        $result = $vehiculeC->modifierVehicule($vehicule, $id_vehicule);
        
        if ($result) {
            header("Location: listVehicules.php?success=update_ok");
            exit();
        } else {
            $error = "Erreur lors de la mise à jour du véhicule";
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
    <title>Modifier Véhicule</title>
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
            margin-bottom: 20%;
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
        select {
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
        select:focus {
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

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--table-border);
        }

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

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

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
            <h1>Modifier Véhicule #<?= htmlspecialchars($id_vehicule) ?></h1>
            <p class="text-lead">Mise à jour des informations du véhicule</p>
        </div>
    </div>
    
    <div class="form-container">
        <?php if (isset($error)): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <?php if (empty($utilisateurs)): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle"></i>Aucun utilisateur disponible - impossible de modifier le véhicule
            </div>
        <?php else: ?>
            <form method="POST" onsubmit="return validateForm()">
                <input type="hidden" name="id_vehicule" value="<?= htmlspecialchars($id_vehicule) ?>">
                
                <div class="form-group">
                    <label for="marque">Marque:</label>
                    <input type="text" id="marque" name="marque" 
                           value="<?= htmlspecialchars($vehiculeData['marque']) ?>">
                    <div class="error-message" id="marque_error"></div>
                </div>
                
                <div class="form-group">
                    <label for="modele">Modèle:</label>
                    <input type="text" id="modele" name="modele" 
                           value="<?= htmlspecialchars($vehiculeData['modele']) ?>">
                    <div class="error-message" id="modele_error"></div>
                </div>
                
                <div class="form-group">
                    <label for="couleur">Couleur:</label>
                    <input type="text" id="couleur" name="couleur" 
                           value="<?= htmlspecialchars($vehiculeData['couleur']) ?>">
                    <div class="error-message" id="couleur_error"></div>
                </div>
                
                <div class="form-group">
                    <label for="plaque">Plaque d'immatriculation:</label>
                    <input type="text" id="plaque" name="plaque" 
                           value="<?= htmlspecialchars($vehiculeData['plaque_immatriculation']) ?>" placeholder="Ex: AB-1234">
                    <div class="error-message" id="plaque_error"></div>
                </div>
                
                <div class="form-group">
                    <label for="nb_places">Nombre de places:</label>
                    <input type="number" id="nb_places" name="nb_places" min="2" max="10"
                           value="<?= htmlspecialchars($vehiculeData['nb_places']) ?>">
                    <div class="error-message" id="nb_places_error"></div>
                </div>
                
                <div class="form-group">
                    <label for="id_utilisateur">Propriétaire:</label>
                    <select id="id_utilisateur" name="id_utilisateur">
                        <option value="">-- Sélectionnez un propriétaire --</option>
                        <?php foreach ($utilisateurs as $user): ?>
                            <option value="<?= $user['id_utilisateur'] ?>"
                                <?= $user['id_utilisateur'] == $vehiculeData['id_utilisateur'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="error-message" id="id_utilisateur_error"></div>
                </div>
                
                <div class="form-actions">
                    <a href="listVehicules.php" class="button button-secondary">
                        <i class="fas fa-arrow-left"></i> Annuler
                    </a>
                    <button type="submit" class="button button-primary">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validation du formulaire
        function validateForm() {
            let isValid = true;
            
            // Validation de la marque
            const marque = document.getElementById('marque');
            if (marque.value.trim() === '') {
                showError(marque, 'La marque est obligatoire');
                isValid = false;
            } else {
                clearError(marque);
            }
            
            // Validation du modèle
            const modele = document.getElementById('modele');
            if (modele.value.trim() === '') {
                showError(modele, 'Le modèle est obligatoire');
                isValid = false;
            } else {
                clearError(modele);
            }
            
            // Validation de la couleur
            const couleur = document.getElementById('couleur');
            if (couleur.value.trim() === '') {
                showError(couleur, 'La couleur est obligatoire');
                isValid = false;
            } else {
                clearError(couleur);
            }
            
            // Validation de la plaque
            const plaque = document.getElementById('plaque');
            const plaqueValue = plaque.value.trim();
            if (plaqueValue === '') {
                showError(plaque, 'La plaque est obligatoire');
                isValid = false;
            } else if (!/^[A-Za-z]{1,4}[\- ][0-9]{1,6}$/.test(plaqueValue)) {
                showError(plaque, 'Format invalide (ex: AB-123 ou ABC 1234)');
                isValid = false;
            } else {
                clearError(plaque);
            }
            
            // Validation du nombre de places
            const nbPlaces = document.getElementById('nb_places');
            if (nbPlaces.value === '') {
                showError(nbPlaces, 'Le nombre de places est obligatoire');
                isValid = false;
            } else if (!/^\d+$/.test(nbPlaces.value)) {
                showError(nbPlaces, 'Doit être un nombre entier');
                isValid = false;
            } else if (parseInt(nbPlaces.value) < 2 || parseInt(nbPlaces.value) > 10) {
                showError(nbPlaces, 'Doit être entre 2 et 10');
                isValid = false;
            } else {
                clearError(nbPlaces);
            }
            
            // Validation de l'utilisateur
            const idUtilisateur = document.getElementById('id_utilisateur');
            if (idUtilisateur.value === '') {
                showError(idUtilisateur, 'Veuillez sélectionner un propriétaire');
                isValid = false;
            } else {
                clearError(idUtilisateur);
            }
            
            return isValid;
        }
        
        function showError(input, message) {
            const errorElement = document.getElementById(`${input.id}_error`);
            input.style.borderColor = 'var(--danger-color)';
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }
        
        function clearError(input) {
            const errorElement = document.getElementById(`${input.id}_error`);
            input.style.borderColor = 'var(--table-border)';
            errorElement.style.display = 'none';
        }
        
        // Validation en temps réel
        const inputs = document.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            // Pour les champs texte, validation pendant la saisie si erreur existe
            if (input.type === 'text' || input.type === 'number' || input.tagName === 'SELECT') {
                input.addEventListener('input', function() {
                    if (this.style.borderColor === 'var(--danger-color)') {
                        validateField(this);
                    }
                });
            }
        });
        
        function validateField(input) {
            if (input.id === 'marque') {
                if (input.value.trim() === '') {
                    showError(input, 'La marque est obligatoire');
                } else {
                    clearError(input);
                }
            } else if (input.id === 'modele') {
                if (input.value.trim() === '') {
                    showError(input, 'Le modèle est obligatoire');
                } else {
                    clearError(input);
                }
            } else if (input.id === 'couleur') {
                if (input.value.trim() === '') {
                    showError(input, 'La couleur est obligatoire');
                } else {
                    clearError(input);
                }
            } else if (input.id === 'plaque') {
                const value = input.value.trim();
                if (value === '') {
                    showError(input, 'La plaque est obligatoire');
                } else if (!/^[A-Za-z]{1,4}[\- ][0-9]{1,6}$/.test(value)) {
                    showError(input, 'Format invalide (ex: AB-123 ou ABC 1234)');
                } else {
                    clearError(input);
                }
            } else if (input.id === 'nb_places') {
                if (input.value === '') {
                    showError(input, 'Le nombre de places est obligatoire');
                } else if (!/^\d+$/.test(input.value)) {
                    showError(input, 'Doit être un nombre entier');
                } else if (parseInt(input.value) < 2 || parseInt(input.value) > 10) {
                    showError(input, 'Doit être entre 2 et 10');
                } else {
                    clearError(input);
                }
            } else if (input.id === 'id_utilisateur') {
                if (input.value === '') {
                    showError(input, 'Veuillez sélectionner un propriétaire');
                } else {
                    clearError(input);
                }
            }
        }
        
        // Formatage automatique de la plaque (majuscules)
        const plaqueField = document.getElementById('plaque');
        if (plaqueField) {
            plaqueField.addEventListener('input', function() {
                this.value = this.value.toUpperCase();
            });
        }
    });
</script>
</body>
</html>
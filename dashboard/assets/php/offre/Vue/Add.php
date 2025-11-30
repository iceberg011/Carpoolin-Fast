<?php
include_once '../Controller/PartenaireC.php';
include_once '../Model/Partenaire.php';

// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Définir le fuseau horaire pour l'Europe/Paris
date_default_timezone_set('Europe/Paris');

// Vérifier la date du serveur
$server_date = date('Y-m-d');
file_put_contents('debug.txt', "Server Date: " . $server_date . "\nTimezone: " . date_default_timezone_get() . "\n", FILE_APPEND);

// Initialiser la variable d'erreur
$error = null;

// Traitement de la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Journal de débogage pour vérifier les données POST
        file_put_contents('debug.txt', "POST Data (Partenaire): " . print_r($_POST, true) . "\n", FILE_APPEND);
        file_put_contents('debug.txt', "FILES Data (Logo): " . print_r($_FILES, true) . "\n", FILE_APPEND);

        // Vérifier que tous les champs requis sont présents
        if (
            isset($_POST['nom']) &&
            isset($_POST['secteur_activite']) &&
            isset($_POST['contact_principal']) &&
            isset($_POST['email']) &&
            isset($_POST['telephone']) &&
            isset($_POST['date_creation']) &&
            isset($_POST['statut'])
        ) {
            // Validation des champs
            $nom = trim($_POST['nom']);
            $secteur_activite = trim($_POST['secteur_activite']);
            $contact_principal = trim($_POST['contact_principal']);
            $email = trim($_POST['email']);
            $telephone = trim($_POST['telephone']);
            $date_creation = date('Y-m-d'); // Ignorer la valeur soumise, utiliser la date du serveur
            $statut = trim($_POST['statut']);
            $logo = null;

            // Validation de base
            if (empty($nom)) {
                throw new Exception("Le nom est requis.");
            }
            if (empty($secteur_activite)) {
                throw new Exception("Le secteur d'activité est requis.");
            }
            if (empty($contact_principal)) {
                throw new Exception("Le contact principal est requis.");
            }
            if (!preg_match("/^[a-zA-Z\s\-\']+$/", $contact_principal)) {
                throw new Exception("Le contact principal doit contenir uniquement des lettres, espaces, traits d'union ou apostrophes.");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("L'email est invalide.");
            }
            if (!preg_match('/^\+?\d{10,15}$/', $telephone)) {
                throw new Exception("Le numéro de téléphone est invalide (ex. +1234567890).");
            }
            if (!in_array($statut, ['actif', 'inactif'])) {
                throw new Exception("Le statut doit être 'actif' ou 'inactif'.");
            }

            // Gestion du fichier logo (optionnel)
            if (!empty($_FILES['logo']['name'])) {
                $allowed_types = ['image/png', 'image/jpeg', 'image/jpg'];
                $max_size = 2 * 1024 * 1024; // 2MB
                $file_type = $_FILES['logo']['type'];
                $file_size = $_FILES['logo']['size'];
                $file_tmp = $_FILES['logo']['tmp_name'];
                $file_ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                $file_name = 'logo_' . uniqid() . '.' . $file_ext;
                $upload_dir = 'C:/xampp/htdocs/Atelier 2A23/uploads/logos/';
                $upload_path = $upload_dir . $file_name;
                $db_path = 'uploads/logos/' . $file_name;

                // Debugging
                file_put_contents('debug.txt', "Logo Upload Attempt:\n- File: {$_FILES['logo']['name']}\n- Type: $file_type\n- Size: $file_size\n- Temp: $file_tmp\n- Target: $upload_path\n- DB Path: $db_path\n", FILE_APPEND);

                // Valider le type et la taille
                if (!in_array($file_type, $allowed_types)) {
                    throw new Exception("Le logo doit être au format PNG, JPG ou JPEG.");
                }
                if ($file_size > $max_size) {
                    throw new Exception("Le logo ne doit pas dépasser 2 Mo.");
                }

                // Créer le répertoire si nécessaire
                if (!is_dir($upload_dir)) {
                    if (!mkdir($upload_dir, 0755, true)) {
                        throw new Exception("Impossible de créer le répertoire des logos : $upload_dir");
                    }
                    file_put_contents('debug.txt', "Created directory: $upload_dir\n", FILE_APPEND);
                }

                // Vérifier les permissions
                if (!is_writable($upload_dir)) {
                    throw new Exception("Le répertoire des logos n'est pas accessible en écriture : $upload_dir");
                }

                // Déplacer le fichier
                if (!move_uploaded_file($file_tmp, $upload_path)) {
                    throw new Exception("Erreur lors du téléchargement du logo vers : $upload_path");
                }

                // Vérifier que le fichier a été déplacé
                if (!file_exists($upload_path)) {
                    throw new Exception("Le fichier logo n'a pas été trouvé après le déplacement : $upload_path");
                }

                $logo = $db_path;
                file_put_contents('debug.txt', "Logo uploaded successfully: $upload_path\nStored in DB as: $db_path\n", FILE_APPEND);
            }

            // Création de l'objet Partenaire
            $p = new Partenaire(
                $nom,
                $secteur_activite,
                $contact_principal,
                $email,
                $telephone,
                $date_creation,
                $statut,
                $logo
            );

            // Ajout du partenaire
            $pc = new PartenaireC();
            $pc->addPartenaire($p);

            // Redirection vers la liste des partenaires
            header('Location: listePartenaires.php');
            exit();
        } else {
            $error = "Tous les champs sont requis.";
            file_put_contents('debug.txt', "Missing required fields: " . print_r($_POST, true) . "\n", FILE_APPEND);
        }
    } catch (Exception $e) {
        $error = "Erreur lors de l'ajout du partenaire : " . $e->getMessage();
        file_put_contents('debug.txt', "Erreur ajout partenaire : " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString() . "\n", FILE_APPEND);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Partenaire</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            max-width: 600px;
            width: 100%;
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

        .header {
            padding: 20px;
            background-color: var(--primary-color);
            color: white;
            border-bottom: 3px solid var(--gold-accent);
            text-align: center;
            margin-bottom: 24px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 600;
            letter-spacing: -0.5px;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        label {
            display: block;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border-radius: var(--border-radius-sm);
            border: 1px solid rgba(0, 0, 0, 0.15);
            background-color: var(--light-color);
            color: var(--text-primary);
            font-size: 14px;
            transition: border-color var(--transition-speed), box-shadow var(--transition-speed);
        }

        [data-theme="dark"] input,
        [data-theme="dark"] select,
        [data-theme="dark"] textarea {
            background-color: var(--secondary-color);
            color: var(--text-primary);
            border-color: rgba(255, 255, 255, 0.08);
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }

        input[readonly] {
            background-color: rgba(0, 0, 0, 0.05);
            cursor: not-allowed;
        }

        [data-theme="dark"] input[readonly] {
            background-color: rgba(255, 255, 255, 0.05);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            padding: 12px 24px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: all var(--transition-speed);
            box-shadow: 0 2px 6px rgba(46, 125, 50, 0.3);
            width: 100%;
        }

        button:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.4);
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            padding: 10px 16px;
            background-color: var(--accent-color);
            color: white;
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            font-size: 14px;
            margin-bottom: 20px;
            transition: all var(--transition-speed);
        }

        .back-button:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .back-button i {
            margin-right: 8px;
            font-size: 12px;
        }

        .error {
            color: var(--danger-color);
            font-size: 13px;
            margin-top: 6px;
            display: none;
            animation: slideIn 0.3s ease-out;
        }

        .error.show {
            display: block;
        }

        .server-error {
            color: var(--danger-color);
            font-size: 14px;
            margin-bottom: 20px;
            text-align: center;
            background-color: rgba(244, 67, 54, 0.1);
            padding: 10px;
            border-radius: var(--border-radius-sm);
        }

        /* Improved logo input styling */
        input[type="file"] {
            padding: 10px;
            border: 1px solid rgba(0, 0, 0, 0.15);
            border-radius: var(--border-radius-sm);
            background-color: var(--light-color);
            color: var(--text-primary);
            font-size: 14px;
            cursor: pointer;
            transition: all var(--transition-speed);
            position: relative;
            overflow: hidden;
        }

        [data-theme="dark"] input[type="file"] {
            background-color: var(--secondary-color);
            border-color: rgba(255, 255, 255, 0.08);
            color: var(--text-primary);
        }

        input[type="file"]:hover {
            border-color: var(--primary-color);
            background-color: rgba(46, 125, 50, 0.05);
        }

        input[type="file"]:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
            outline: none;
        }

        input[type="file"]::-webkit-file-upload-button {
            padding: 8px 16px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius-sm);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color var(--transition-speed);
            margin-right: 10px;
        }

        input[type="file"]::-webkit-file-upload-button:hover {
            background-color: var(--primary-hover);
        }

        input[type="file"]::-webkit-file-upload-button:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        .logo-preview {
            margin-top: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 120px;
            background-color: rgba(0, 0, 0, 0.05);
            border-radius: var(--border-radius-sm);
            overflow: hidden;
            position: relative;
        }

        [data-theme="dark"] .logo-preview {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .logo-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: none;
        }

        .logo-preview img.visible {
            display: block;
        }

        .logo-preview-placeholder {
            color: var(--text-secondary);
            font-size: 13px;
            text-align: center;
            display: block;
        }

        .logo-preview:has(img.visible) .logo-preview-placeholder {
            display: none;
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
                padding: 16px;
            }
            h1 {
                font-size: 1.8rem;
            }
            input, select, textarea {
                padding: 10px;
                font-size: 13px;
            }
            button, .back-button {
                padding: 10px 16px;
                font-size: 13px;
            }
            .error {
                font-size: 12px;
            }
            input[type="file"] {
                padding: 8px;
                font-size: 13px;
            }
            input[type="file"]::-webkit-file-upload-button {
                padding: 6px 12px;
                font-size: 13px;
            }
            .logo-preview {
                height: 100px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Ajouter un Partenaire</h1>
        </div>

        <a href="listePartenaires.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Revenir à la liste des partenaires
        </a>

        <?php if (isset($error)) { ?>
            <div class="server-error"><?= htmlspecialchars($error); ?></div>
        <?php } ?>

        <form id="partenaireForm" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nom">Nom :</label>
                <input type="text" name="nom" id="nom">
                <div id="nom-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="secteur_activite">Secteur d'activité :</label>
                <input type="text" name="secteur_activite" id="secteur_activite">
                <div id="secteur_activite-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="contact_principal">Contact principal :</label>
                <input type="text" name="contact_principal" id="contact_principal" placeholder="Jean Dupont">
                <div id="contact_principal-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="email">Email :</label>
                <input type="text" name="email" id="email">
                <div id="email-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone :</label>
                <input type="text" name="telephone" id="telephone" placeholder="+1234567890">
                <div id="telephone-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="date_creation">Date de création :</label>
                <input type="text" name="date_creation" id="date_creation" readonly>
                <div id="date_creation-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="statut">Statut :</label>
                <select name="statut" id="statut">
                    <option value="">-- Choisir un statut --</option>
                    <option value="actif">Actif</option>
                    <option value="inactif">Inactif</option>
                </select>
                <div id="statut-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="logo">Logo (PNG, JPG, max 2Mo) :</label>
                <input type="file" name="logo" id="logo" accept="image/png,image/jpeg,image/jpg">
                <div class="logo-preview">
                    <img id="logo-preview-img" src="#" alt="Aperçu du logo">
                    <span class="logo-preview-placeholder">Aucun logo sélectionné</span>
                </div>
                <div id="logo-error" class="error"></div>
            </div>

            <button type="submit">Ajouter</button>
        </form>
    </div>

    <script>
        // Définir la date de création à la date du jour
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const dateCreationInput = document.getElementById('date_creation');
            if (dateCreationInput) {
                dateCreationInput.value = today;
                console.log('Date création définie à : ', today);
            }

            // Gestion de l'aperçu du logo
            const logoInput = document.getElementById('logo');
            const logoPreviewImg = document.getElementById('logo-preview-img');
            if (logoInput && logoPreviewImg) {
                logoInput.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            logoPreviewImg.src = e.target.result;
                            logoPreviewImg.classList.add('visible');
                        };
                        reader.readAsDataURL(file);
                    } else {
                        logoPreviewImg.classList.remove('visible');
                        logoPreviewImg.src = '#';
                    }
                });
            }
        });

        // Validation du formulaire
        const form = document.getElementById('partenaireForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                let isValid = true;

                // Réinitialiser les messages d'erreur
                document.querySelectorAll('.error').forEach(error => {
                    error.textContent = '';
                    error.classList.remove('show');
                });

                // Valider nom
                const nom = document.getElementById('nom').value.trim();
                if (!nom) {
                    showError('nom', 'Le nom est requis.');
                    isValid = false;
                }

                // Valider secteur_activite
                const secteurActivite = document.getElementById('secteur_activite').value.trim();
                if (!secteurActivite) {
                    showError('secteur_activite', 'Le secteur d\'activité est requis.');
                    isValid = false;
                }

                // Valider contact_principal
                const contactPrincipal = document.getElementById('contact_principal').value.trim();
                if (!contactPrincipal) {
                    showError('contact_principal', 'Le contact principal est requis.');
                    isValid = false;
                } else if (!/^[a-zA-Z\s\-\']+$/.test(contactPrincipal)) {
                    showError('contact_principal', 'Le contact principal doit contenir uniquement des lettres, espaces, traits d\'union ou apostrophes.');
                    isValid = false;
                }

                // Valider email
                const email = document.getElementById('email').value.trim();
                if (!email) {
                    showError('email', 'L\'email est requis.');
                    isValid = false;
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    showError('email', 'L\'email est invalide.');
                    isValid = false;
                }

                // Valider telephone
                const telephone = document.getElementById('telephone').value.trim();
                if (!telephone) {
                    showError('telephone', 'Le numéro de téléphone est requis.');
                    isValid = false;
                } else if (!/^\+?\d{10,15}$/.test(telephone)) {
                    showError('telephone', 'Le numéro de téléphone doit contenir 10 à 15 chiffres, optionnellement précédé de + (ex. +1234567890).');
                    isValid = false;
                }

                // Valider date_creation
                const dateCreation = document.getElementById('date_creation').value;
                const today = new Date().toISOString().split('T')[0];
                if (!dateCreation) {
                    showError('date_creation', 'La date de création est requise.');
                    isValid = false;
                } else if (dateCreation !== today) {
                    showError('date_creation', 'La date de création doit être aujourd\'hui (' + today + ').');
                    isValid = false;
                }

                // Valider statut
                const statut = document.getElementById('statut').value;
                if (!statut) {
                    showError('statut', 'Veuillez sélectionner un statut.');
                    isValid = false;
                }

                // Valider logo (optionnel)
                const logo = document.getElementById('logo').files[0];
                if (logo) {
                    const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
                    const maxSize = 2 * 1024 * 1024; // 2MB
                    if (!allowedTypes.includes(logo.type)) {
                        showError('logo', 'Le logo doit être au format PNG, JPG ou JPEG.');
                        isValid = false;
                    } else if (logo.size > maxSize) {
                        showError('logo', 'Le logo ne doit pas dépasser 2 Mo.');
                        isValid = false;
                    }
                }

                // Soumettre le formulaire si valide
                if (isValid) {
                    this.submit();
                }
            });

            // Validation en temps réel
            ['nom', 'secteur_activite', 'contact_principal', 'email', 'telephone', 'statut'].forEach(fieldId => {
                const input = document.getElementById(fieldId);
                if (input) {
                    input.addEventListener('input', function() {
                        validateField(fieldId);
                    });
                }
            });

            // Validation spécifique pour le logo
            const logoInput = document.getElementById('logo');
            if (logoInput) {
                logoInput.addEventListener('change', function() {
                    validateField('logo');
                });
            }
        }

        // Fonction de validation de champ individuel
        function validateField(fieldId) {
            const input = document.getElementById(fieldId);
            const value = input.type === 'file' ? input.files[0] : input.value.trim();
            const errorElement = document.getElementById(`${fieldId}-error`);

            switch(fieldId) {
                case 'nom':
                    if (!value) {
                        showError(fieldId, 'Le nom est requis.');
                        return false;
                    }
                    break;
                case 'secteur_activite':
                    if (!value) {
                        showError(fieldId, 'Le secteur d\'activité est requis.');
                        return false;
                    }
                    break;
                case 'contact_principal':
                    if (!value) {
                        showError(fieldId, 'Le contact principal est requis.');
                        return false;
                    } else if (!/^[a-zA-Z\s\-\']+$/.test(value)) {
                        showError(fieldId, 'Le contact principal doit contenir uniquement des lettres, espaces, traits d\'union ou apostrophes.');
                        return false;
                    }
                    break;
                case 'email':
                    if (!value) {
                        showError(fieldId, 'L\'email est requis.');
                        return false;
                    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                        showError(fieldId, 'L\'email est invalide.');
                        return false;
                    }
                    break;
                case 'telephone':
                    if (!value) {
                        showError(fieldId, 'Le numéro de téléphone est requis.');
                        return false;
                    } else if (!/^\+?\d{10,15}$/.test(value)) {
                        showError(fieldId, 'Le numéro de téléphone doit contenir 10 à 15 chiffres, optionnellement précédé de + (ex. +1234567890).');
                        return false;
                    }
                    break;
                case 'statut':
                    if (!value) {
                        showError(fieldId, 'Veuillez sélectionner un statut.');
                        return false;
                    }
                    break;
                case 'logo':
                    if (value) {
                        const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
                        const maxSize = 2 * 1024 * 1024; // 2MB
                        if (!allowedTypes.includes(value.type)) {
                            showError(fieldId, 'Le logo doit être au format PNG, JPG ou JPEG.');
                            return false;
                        } else if (value.size > maxSize) {
                            showError(fieldId, 'Le logo ne doit pas dépasser 2 Mo.');
                            return false;
                        }
                    }
                    break;
            }
            errorElement.textContent = '';
            errorElement.classList.remove('show');
            return true;
        }

        // Fonction pour afficher les messages d'erreur
        function showError(fieldId, message) {
            const errorElement = document.getElementById(`${fieldId}-error`);
            errorElement.textContent = message;
            errorElement.classList.add('show');
        }

        // Ajouter des styles pour l'accessibilité
        document.querySelectorAll('input, select, textarea, button').forEach(element => {
            element.addEventListener('focus', () => {
                element.style.boxShadow = `0 0 0 3px rgba(46, 125, 50, 0.3)`;
            });
            element.addEventListener('blur', () => {
                element.style.boxShadow = 'none';
            });
        });
    </script>
</body>
</html>
<?php
include_once '../Controller/PartenaireC.php';
include_once '../Model/Partenaire.php';

// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$error = null;

if (isset($_GET['id'])) {
    $pc = new PartenaireC();
    $p = $pc->getPartenaire($_GET['id']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            // Server-side validation
            if (
                !empty($_POST['nom']) &&
                !empty($_POST['secteur_activite']) &&
                !empty($_POST['contact_principal']) &&
                filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) &&
                preg_match('/^\+?\d{10,15}$/', $_POST['telephone']) &&
                !empty($_POST['date_creation']) &&
                in_array($_POST['statut'], ['actif', 'inactif'])
            ) {
                $logo = $p['logo']; // Keep existing logo by default

                // Gestion du fichier logo
                if (!empty($_FILES['logo']['name'])) {
                    $allowed_types = ['image/png', 'image/jpeg', 'image/jpg'];
                    $max_size = 2 * 1024 * 1024; // 2MB
                    $file_type = $_FILES['logo']['type'];
                    $file_size = $_FILES['logo']['size'];
                    $file_tmp = $_FILES['logo']['tmp_name'];
                    $file_ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                    $file_name = uniqid('logo_') . '.' . $file_ext;
                    $upload_dir = 'uploads/logos/';
                    $upload_path = $upload_dir . $file_name;

                    if (!in_array($file_type, $allowed_types)) {
                        throw new Exception("Le logo doit être au format PNG, JPG ou JPEG.");
                    }
                    if ($file_size > $max_size) {
                        throw new Exception("Le logo ne doit pas dépasser 2 Mo.");
                    }
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    if (!move_uploaded_file($file_tmp, $upload_path)) {
                        throw new Exception("Erreur lors du téléchargement du logo.");
                    }
                    // Delete old logo if it exists
                    if ($logo && file_exists($logo)) {
                        unlink($logo);
                    }
                    $logo = $upload_path;
                }

                $partenaire = new Partenaire(
                    $_POST['nom'],
                    $_POST['secteur_activite'],
                    $_POST['contact_principal'],
                    $_POST['email'],
                    $_POST['telephone'],
                    $_POST['date_creation'],
                    $_POST['statut'],
                    $logo
                );
                $pc->updatePartenaire($_POST['id_partenaire'], $partenaire);
                header('Location: ListePartenaires.php');
                exit();
            } else {
                $error = "Veuillez remplir correctement tous les champs.";
            }
        } catch (Exception $e) {
            $error = "Erreur lors de la modification du partenaire : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Partenaire</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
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

        input, select {
            width: 100%;
            padding: 12px;
            border-radius: var(--border-radius-sm);
            border: 1px solid rgba(0, 0, 0, 0.15);
            background-color: var(--light-color);
            color: var(--text-primary);
            font-size: 14px;
            transition: border-color var(--transition-speed), box-shadow var(--transition-speed);
        }

        input[type="file"] {
            padding: 10px 0;
        }

        input:focus, select:focus, input[type="file"]:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }

        input[readonly] {
            background-color: rgba(0, 0, 0, 0.05);
            cursor: not-allowed;
        }

        .button {
            padding: 12px 24px;
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all var(--transition-speed);
            font-size: 14px;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background-color: var(--primary-color);
            color: white;
            width: 100%;
        }

        .button:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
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

        .logo-preview {
            max-width: 100px;
            max-height: 100px;
            margin-top: 10px;
            display: block;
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
            .button, .back-button {
                padding: 10px 16px;
                font-size: 13px;
            }
            .error {
                font-size: 12px;
            }
            .logo-preview {
                max-width: 80px;
                max-height: 80px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Modifier un Partenaire</h1>
        </div>

        <a href="javascript:history.back()" class="back-button">
            <i>↩</i> Revenir en arrière
        </a>

        <?php if (!empty($error)): ?>
            <div class="error show"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form id="partenaireForm" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="id_partenaire">ID</label>
                <input type="text" name="id_partenaire" id="id_partenaire" value="<?= htmlspecialchars($p['id_partenaire']); ?>" readonly>
                <div id="id_partenaire-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($p['nom']); ?>">
                <div id="nom-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="secteur_activite">Secteur d'activité</label>
                <input type="text" name="secteur_activite" id="secteur_activite" value="<?= htmlspecialchars($p['secteur_activite']); ?>">
                <div id="secteur_activite-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="contact_principal">Contact principal</label>
                <input type="text" name="contact_principal" id="contact_principal" value="<?= htmlspecialchars($p['contact_principal']); ?>">
                <div id="contact_principal-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" value="<?= htmlspecialchars($p['email']); ?>">
                <div id="email-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="text" name="telephone" id="telephone" value="<?= htmlspecialchars($p['telephone']); ?>">
                <div id="telephone-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="date_creation">Date de création</label>
                <input type="text" name="date_creation" id="date_creation" readonly>
                <div id="date_creation-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="statut">Statut</label>
                <select name="statut" id="statut">
                    <option value="">-- Choisir --</option>
                    <option value="actif" <?= $p['statut'] === 'actif' ? 'selected' : '' ?>>Actif</option>
                    <option value="inactif" <?= $p['statut'] === 'inactif' ? 'selected' : '' ?>>Inactif</option>
                </select>
                <div id="statut-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="logo">Logo (PNG, JPG, max 2Mo) :</label>
                <?php if ($p['logo']): ?>
                    <img src="<?= htmlspecialchars($p['logo']) ?>" alt="Logo actuel" class="logo-preview">
                <?php endif; ?>
                <input type="file" name="logo" id="logo" accept="image/png,image/jpeg,image/jpg">
                <div id="logo-error" class="error"></div>
            </div>

            <button type="submit" class="button">Modifier</button>
        </form>
    </div>

    <script>
        // Set today's date
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const dateCreationInput = document.getElementById('date_creation');
            if (dateCreationInput) {
                dateCreationInput.value = today;
            }
        });

        // Form validation
        const form = document.getElementById('partenaireForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                let isValid = true;

                // Reset error messages
                document.querySelectorAll('.error').forEach(error => {
                    error.textContent = '';
                    error.classList.remove('show');
                });

                // Validate nom
                const nom = document.getElementById('nom').value.trim();
                if (!nom) {
                    showError('nom', 'Le nom est requis.');
                    isValid = false;
                } else if (nom.length < 3) {
                    showError('nom', 'Le nom doit contenir au moins 3 caractères.');
                    isValid = false;
                }

                // Validate secteur_activite
                const secteur = document.getElementById('secteur_activite').value.trim();
                if (!secteur) {
                    showError('secteur_activite', 'Le secteur d\'activité est requis.');
                    isValid = false;
                } else if (secteur.length < 3) {
                    showError('secteur_activite', 'Le secteur doit contenir au moins 3 caractères.');
                    isValid = false;
                }

                // Validate contact_principal
                const contact = document.getElementById('contact_principal').value.trim();
                if (!contact) {
                    showError('contact_principal', 'Le contact principal est requis.');
                    isValid = false;
                } else if (contact.length < 3) {
                    showError('contact_principal', 'Le contact doit contenir au moins 3 caractères.');
                    isValid = false;
                }

                // Validate email
                const email = document.getElementById('email').value.trim();
                if (!email) {
                    showError('email', 'L\'email est requis.');
                    isValid = false;
                } else if (!email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                    showError('email', 'Veuillez entrer un email valide.');
                    isValid = false;
                }

                // Validate telephone
                const telephone = document.getElementById('telephone').value.trim();
                if (!telephone) {
                    showError('telephone', 'Le téléphone est requis.');
                    isValid = false;
                } else if (!telephone.match(/^\+?\d{10,15}$/)) {
                    showError('telephone', 'Le téléphone doit contenir 10 à 15 chiffres, optionnellement précédé de +.');
                    isValid = false;
                }

                // Validate date_creation
                const dateCreation = document.getElementById('date_creation').value;
                const today = new Date().toISOString().split('T')[0];
                if (!dateCreation) {
                    showError('date_creation', 'La date de création est requise.');
                    isValid = false;
                } else if (dateCreation !== today) {
                    showError('date_creation', 'La date de création doit être aujourd\'hui.');
                    isValid = false;
                }

                // Validate statut
                const statut = document.getElementById('statut').value;
                if (!statut) {
                    showError('statut', 'Veuillez sélectionner un statut.');
                    isValid = false;
                }

                // Validate logo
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

                // If valid, submit form
                if (isValid) {
                    this.submit();
                }
            });

            // Real-time validation on input
            ['nom', 'secteur_activite', 'contact_principal', 'email', 'telephone', 'statut', 'logo'].forEach(fieldId => {
                const input = document.getElementById(fieldId);
                input.addEventListener('input', function() {
                    validateField(fieldId);
                });
                input.addEventListener('change', function() {
                    validateField(fieldId);
                });
            });
        }

        // Function to validate individual field
        function validateField(fieldId) {
            const input = document.getElementById(fieldId);
            const value = input.type === 'file' ? input.files[0] : input.value.trim();
            const errorElement = document.getElementById(`${fieldId}-error`);
            
            switch(fieldId) {
                case 'nom':
                case 'secteur_activite':
                case 'contact_principal':
                    if (!value) {
                        showError(fieldId, `Le ${fieldId.replace('_', ' ')} est requis.`);
                        return false;
                    } else if (value.length < 3) {
                        showError(fieldId, `Le ${fieldId.replace('_', ' ')} doit contenir au moins 3 caractères.`);
                        return false;
                    }
                    break;
                case 'email':
                    if (!value) {
                        showError(fieldId, 'L\'email est requis.');
                        return false;
                    } else if (!value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                        showError(fieldId, 'Veuillez entrer un email valide.');
                        return false;
                    }
                    break;
                case 'telephone':
                    if (!value) {
                        showError(fieldId, 'Le téléphone est requis.');
                        return false;
                    } else if (!value.match(/^\+?\d{10,15}$/)) {
                        showError(fieldId, 'Le téléphone doit contenir 10 à 15 chiffres, optionnellement précédé de +.');
                        return false;
                    }
                    break;
                case 'date_creation':
                    const today = new Date().toISOString().split('T')[0];
                    if (!value) {
                        showError(fieldId, 'La date de création est requise.');
                        return false;
                    } else if (value !== today) {
                        showError(fieldId, 'La date de création doit être aujourd\'hui.');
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

        // Function to show error message
        function showError(fieldId, message) {
            const errorElement = document.getElementById(`${fieldId}-error`);
            errorElement.textContent = message;
            errorElement.classList.add('show');
        }

        // Add focus styling for accessibility
        document.querySelectorAll('input, select, button').forEach(element => {
            element.addEventListener('focus', () => {
                element.style.boxShadow = `0 0 0 3px rgba(46, 125, 50, 0.3)`;
            });
            element.addEventListener('blur', () => {
                element.style.boxShadow = 'none';
            });
        });

        // Dark mode integration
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
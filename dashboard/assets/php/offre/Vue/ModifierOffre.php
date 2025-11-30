<?php
include_once '../Controller/OffreC.php';
include_once '../Model/Offre.php';

if (isset($_GET['id'])) {
    $oc = new OffreC();
    $offre = $oc->getOffre($_GET['id']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $o = new Offre(
            $_POST['id_partenaire'],
            $_POST['nbre_point'],
            $_POST['description'],
            $_POST['date_debut'],
            $_POST['date_fin'],
            $_POST['type_offre']
        );
        $oc->updateOffre($_POST['id_offre'], $o);
        header('Location: ListeOffres.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Offre</title>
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

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }

        input[readonly] {
            background-color: rgba(0, 0, 0, 0.05);
            cursor: not-allowed;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Modifier une Offre</h1>
        </div>

        <a href="javascript:history.back()" class="back-button">
            <i>↩</i> Revenir en arrière
        </a>

        <form id="offreForm" method="POST">
            <div class="form-group">
                <label for="id_offre">ID</label>
                <input type="text" name="id_offre" id="id_offre" value="<?= htmlspecialchars($offre['id_offre']); ?>" readonly>
                <div id="id_offre-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="id_partenaire">ID Partenaire</label>
                <input type="text" name="id_partenaire" id="id_partenaire" value="<?= htmlspecialchars($offre['id_partenaire']); ?>">
                <div id="id_partenaire-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="nbre_point">Nombre de points</label>
                <input type="text" name="nbre_point" id="nbre_point" value="<?= htmlspecialchars($offre['nbre_point']); ?>">
                <div id="nbre_point-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description"><?= htmlspecialchars($offre['description']); ?></textarea>
                <div id="description-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="date_debut">Date début</label>
                <input type="text" name="date_debut" id="date_debut" readonly>
                <div id="date_debut-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="date_fin">Date fin</label>
                <input type="text" name="date_fin" id="date_fin" value="<?= htmlspecialchars($offre['date_fin']); ?>">
                <div id="date_fin-error" class="error"></div>
            </div>

            <div class="form-group">
                <label for="type_offre">Type d'offre</label>
                <select name="type_offre" id="type_offre">
                    <option value="">-- Choisir un type --</option>
                    <option value="réduction" <?= $offre['type_offre'] === 'réduction' ? 'selected' : '' ?>>Réduction</option>
                    <option value="offre spéciale" <?= $offre['type_offre'] === 'offre spéciale' ? 'selected' : '' ?>>Offre spéciale</option>
                </select>
                <div id="type_offre-error" class="error"></div>
            </div>

            <button type="submit" class="button">Modifier</button>
        </form>
    </div>

    <script>
        // Set today's date for date_debut
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const dateDebutInput = document.getElementById('date_debut');
            if (dateDebutInput) {
                dateDebutInput.value = today;
            }
        });

        // Form validation
        const form = document.getElementById('offreForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                let isValid = true;

                // Reset error messages
                document.querySelectorAll('.error').forEach(error => {
                    error.textContent = '';
                    error.classList.remove('show');
                });

                // Validate id_partenaire
                const idPartenaire = document.getElementById('id_partenaire').value.trim();
                if (!idPartenaire) {
                    showError('id_partenaire', 'L\'ID du partenaire est requis.');
                    isValid = false;
                } else if (!/^\d+$/.test(idPartenaire)) {
                    showError('id_partenaire', 'L\'ID du partenaire doit être un nombre.');
                    isValid = false;
                }

                // Validate nbre_point
                const nbrePoint = document.getElementById('nbre_point').value.trim();
                if (!nbrePoint) {
                    showError('nbre_point', 'Le nombre de points est requis.');
                    isValid = false;
                } else if (!/^\d+$/.test(nbrePoint) || parseInt(nbrePoint) <= 0) {
                    showError('nbre_point', 'Le nombre de points doit être un nombre positif.');
                    isValid = false;
                }

                // Validate description
                const description = document.getElementById('description').value.trim();
                if (!description) {
                    showError('description', 'La description est requise.');
                    isValid = false;
                } else if (description.length < 10) {
                    showError('description', 'La description doit contenir au moins 10 caractères.');
                    isValid = false;
                }

                // Validate date_debut
                const dateDebut = document.getElementById('date_debut').value;
                const today = new Date().toISOString().split('T')[0];
                if (!dateDebut) {
                    showError('date_debut', 'La date de début est requise.');
                    isValid = false;
                } else if (dateDebut !== today) {
                    showError('date_debut', 'La date de début doit être aujourd\'hui.');
                    isValid = false;
                }

                // Validate date_fin
                const dateFin = document.getElementById('date_fin').value.trim();
                let dateFinObj = null;
                if (!dateFin) {
                    showError('date_fin', 'La date de fin est requise.');
                    isValid = false;
                } else if (!/^\d{4}-\d{2}-\d{2}$/.test(dateFin)) {
                    showError('date_fin', 'Le format de la date de fin doit être AAAA-MM-JJ.');
                    isValid = false;
                } else {
                    dateFinObj = new Date(dateFin);
                    const dateDebutObj = new Date(today);
                    if (isNaN(dateFinObj.getTime())) {
                        showError('date_fin', 'La date de fin est invalide.');
                        isValid = false;
                    } else if (dateFinObj < dateDebutObj) {
                        showError('date_fin', 'La date de fin ne peut pas être avant la date de début.');
                        isValid = false;
                    }
                }

                // Validate type_offre
                const typeOffre = document.getElementById('type_offre').value;
                if (!typeOffre) {
                    showError('type_offre', 'Veuillez sélectionner un type d\'offre.');
                    isValid = false;
                }

                // If valid, submit form
                if (isValid) {
                    this.submit();
                }
            });

            // Real-time validation on input
            ['id_partenaire', 'nbre_point', 'description', 'date_fin', 'type_offre'].forEach(fieldId => {
                const input = document.getElementById(fieldId);
                input.addEventListener('input', function() {
                    validateField(fieldId);
                });
            });
        }

        // Function to validate individual field
        function validateField(fieldId) {
            const value = document.getElementById(fieldId).value.trim();
            const errorElement = document.getElementById(`${fieldId}-error`);

            switch(fieldId) {
                case 'id_partenaire':
                    if (!value) {
                        showError(fieldId, 'L\'ID du partenaire est requis.');
                        return false;
                    } else if (!/^\d+$/.test(value)) {
                        showError(fieldId, 'L\'ID du partenaire doit être un nombre.');
                        return false;
                    }
                    break;
                case 'nbre_point':
                    if (!value) {
                        showError(fieldId, 'Le nombre de points est requis.');
                        return false;
                    } else if (!/^\d+$/.test(value) || parseInt(value) <= 0) {
                        showError(fieldId, 'Le nombre de points doit être un nombre positif.');
                        return false;
                    }
                    break;
                case 'description':
                    if (!value) {
                        showError(fieldId, 'La description est requise.');
                        return false;
                    } else if (value.length < 10) {
                        showError(fieldId, 'La description doit contenir au moins 10 caractères.');
                        return false;
                    }
                    break;
                case 'date_fin':
                    if (!value) {
                        showError(fieldId, 'La date de fin est requise.');
                        return false;
                    } else if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
                        showError(fieldId, 'Le format de la date de fin doit être AAAA-MM-JJ.');
                        return false;
                    } else {
                        const dateFinObj = new Date(value);
                        const dateDebutObj = new Date(document.getElementById('date_debut').value);
                        if (isNaN(dateFinObj.getTime())) {
                            showError(fieldId, 'La date de fin est invalide.');
                            return false;
                        } else if (dateFinObj < dateDebutObj) {
                            showError(fieldId, 'La date de fin ne peut pas être avant la date de début.');
                            return false;
                        }
                    }
                    break;
                case 'type_offre':
                    if (!value) {
                        showError(fieldId, 'Veuillez sélectionner un type d\'offre.');
                        return false;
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
        document.querySelectorAll('input, select, textarea, button').forEach(element => {
            element.addEventListener('focus', () => {
                element.style.boxShadow = `0 0 0 3px rgba(46, 125, 50, 0.3)`;
            });
            element.addEventListener('blur', () => {
                element.style.boxShadow = 'none';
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
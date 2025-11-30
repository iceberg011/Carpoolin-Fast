<?php
include_once '../Controller/OffreC.php';
include_once '../Model/Offre.php';

// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Définir le fuseau horaire pour éviter les problèmes de date
date_default_timezone_set('Europe/Paris');

// Connexion à la base de données pour récupérer les partenaires
try {
    $pdo = new PDO("mysql:host=localhost;dbname=couvoiturage", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT id_partenaire, nom FROM partenaire");
    $partenaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $validPartnerIds = array_map('intval', array_column($partenaires, 'id_partenaire'));

    // Journal de débogage pour vérifier les partenaires
    file_put_contents('debug.txt', "Valid Partner IDs: " . print_r($validPartnerIds, true) . "\n", FILE_APPEND);
} catch (PDOException $e) {
    $partenaires = [];
    $validPartnerIds = [];
    $error = "Erreur de connexion à la base de données : " . $e->getMessage();
}

// Traitement de la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Journal de débogage pour vérifier les données POST et la date
        file_put_contents('debug.txt', "POST Data: " . print_r($_POST, true) . "\nServer Date: " . date('Y-m-d') . "\nTimezone: " . date_default_timezone_get() . "\n", FILE_APPEND);

        if (
            isset($_POST['id_partenaire']) &&
            isset($_POST['nbre_point']) &&
            isset($_POST['description']) &&
            isset($_POST['date_debut']) &&
            isset($_POST['date_fin']) &&
            isset($_POST['type_offre'])
        ) {
            // Conversion de l'id_partenaire en entier
            $idPartenaire = (int)$_POST['id_partenaire'];

            // Vérification de l'ID du partenaire
            if (!in_array($idPartenaire, $validPartnerIds)) {
                throw new Exception("L'ID du partenaire n'est pas valide (ID: $idPartenaire).");
            }

            // Utiliser la date du serveur pour date_debut, ignorer la valeur soumise
            $dateDebut = date('Y-m-d');

            // Validation de la date de fin
            $dateFin = trim($_POST['date_fin']);
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFin)) {
                throw new Exception("Format de la date de fin invalide ($dateFin).");
            }
            $dateFinObj = new DateTime($dateFin);
            $dateDebutObj = new DateTime($dateDebut);
            if ($dateFinObj < $dateDebutObj) {
                throw new Exception("La date de fin ne peut pas être avant la date de début ($dateDebut).");
            }

            // Création de l'objet Offre
            $o = new Offre(
                $idPartenaire,
                (int)$_POST['nbre_point'],
                $_POST['description'],
                $dateDebut,
                $dateFin,
                $_POST['type_offre']
            );
            $oc = new OffreC();
            $oc->AddOffre($o);
            header('Location: ListeOffres.php');
            exit();
        } else {
            $error = "Tous les champs sont requis.";
        }
    } catch (Exception $e) {
        $error = "Erreur lors de l'ajout de l'offre : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Offre</title>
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

        .no-partners {
            padding: 20px;
            text-align: center;
            color: var(--text-secondary);
            font-size: 14px;
            background-color: rgba(244, 67, 54, 0.15);
            border-left: 4px solid var(--danger-color);
            border-radius: var(--border-radius-sm);
            margin: 20px 0;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Ajouter une Offre</h1>
        </div>

        <a href="ListeOffres.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Revenir à la liste des offres
        </a>

        <?php if (isset($error)) { ?>
            <div class="server-error"><?= htmlspecialchars($error); ?></div>
        <?php } ?>

        <?php if (empty($partenaires)): ?>
            <div class="no-partners">
                Aucun partenaire disponible. Veuillez ajouter un partenaire d'abord.
                <br>
                <a href="Add.php" class="back-button" style="margin-top: 10px; display: inline-flex;">
                    <i class="fas fa-plus"></i> Ajouter un partenaire
                </a>
            </div>
        <?php else: ?>
            <form id="offreForm" method="POST">
                <div class="form-group">
                    <label for="id_partenaire">Partenaire :</label>
                    <select name="id_partenaire" id="id_partenaire">
                        <option value="">-- Choisir un partenaire --</option>
                        <?php foreach ($partenaires as $p): ?>
                            <option value="<?= htmlspecialchars($p['id_partenaire']) ?>">
                                <?= htmlspecialchars($p['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="id_partenaire-error" class="error"></div>
                </div>

                <div class="form-group">
                    <label for="nbre_point">Nombre de points :</label>
                    <input type="text" name="nbre_point" id="nbre_point">
                    <div id="nbre_point-error" class="error"></div>
                </div>

                <div class="form-group">
                    <label for="description">Description :</label>
                    <textarea name="description" id="description" rows="4"></textarea>
                    <div id="description-error" class="error"></div>
                </div>

                <div class="form-group">
                    <label for="date_debut">Date début :</label>
                    <input type="text" name="date_debut" id="date_debut" readonly>
                    <div id="date_debut-error" class="error"></div>
                </div>

                <div class="form-group">
                    <label for="date_fin">Date fin :</label>
                    <input type="text" name="date_fin" id="date_fin">
                    <div id="date_fin-error" class="error"></div>
                </div>

                <div class="form-group">
                    <label for="type_offre">Type d'offre :</label>
                    <select name="type_offre" id="type_offre">
                        <option value="">-- Choisir un type --</option>
                        <option value="réduction">Réduction</option>
                        <option value="offre spéciale">Offre spéciale</option>
                    </select>
                    <div id="type_offre-error" class="error"></div>
                </div>

                <button type="submit">Ajouter</button>
            </form>
        <?php endif; ?>
    </div>

    <script>
        // Dark mode integration
        window.addEventListener('message', function(event) {
            if (event.data.type === 'themeChange') {
                document.documentElement.setAttribute('data-theme', event.data.theme);
            }
        });

        window.addEventListener('load', function() {
            window.parent.postMessage({ type: 'getTheme' }, '*');
        });

        // Liste des IDs de partenaires valides
        const validPartnerIds = <?= json_encode($validPartnerIds); ?>;

        // Définir la date de début à la date du jour
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const dateDebutInput = document.getElementById('date_debut');
            if (dateDebutInput) {
                dateDebutInput.value = today;
                console.log('Date début définie à : ', today);
            }
        });

        // Validation du formulaire
        const form = document.getElementById('offreForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                let isValid = true;

                // Réinitialiser les messages d'erreur
                document.querySelectorAll('.error').forEach(error => {
                    error.textContent = '';
                    error.classList.remove('show');
                });

                // Valider id_partenaire
                const idPartenaire = document.getElementById('id_partenaire').value;
                if (!idPartenaire) {
                    showError('id_partenaire', 'Veuillez sélectionner un partenaire.');
                    isValid = false;
                } else if (!validPartnerIds.includes(parseInt(idPartenaire))) {
                    showError('id_partenaire', 'Le partenaire sélectionné n\'est pas valide.');
                    isValid = false;
                }

                // Valider nbre_point
                const nbrePoint = document.getElementById('nbre_point').value.trim();
                if (!nbrePoint) {
                    showError('nbre_point', 'Le nombre de points est requis.');
                    isValid = false;
                } else if (!/^\d+$/.test(nbrePoint) || parseInt(nbrePoint) <= 0) {
                    showError('nbre_point', 'Le nombre de points doit être un nombre positif.');
                    isValid = false;
                }

                // Valider description
                const description = document.getElementById('description').value.trim();
                if (!description) {
                    showError('description', 'La description est requise.');
                    isValid = false;
                } else if (description.length < 10) {
                    showError('description', 'La description doit contenir au moins 10 caractères.');
                    isValid = false;
                }

                // Valider date_debut
                const dateDebut = document.getElementById('date_debut').value;
                const today = new Date().toISOString().split('T')[0];
                if (!dateDebut) {
                    showError('date_debut', 'La date de début est requise.');
                    isValid = false;
                } else if (dateDebut !== today) {
                    showError('date_debut', 'La date de début doit être aujourd\'hui (' + today + ').');
                    isValid = false;
                }

                // Valider date_fin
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

                // Valider type_offre
                const typeOffre = document.getElementById('type_offre').value;
                if (!typeOffre) {
                    showError('type_offre', 'Veuillez sélectionner un type d\'offre.');
                    isValid = false;
                }

                // Soumettre le formulaire si valide
                if (isValid) {
                    this.submit();
                }
            });

            // Validation en temps réel
            ['id_partenaire', 'nbre_point', 'description', 'date_fin', 'type_offre'].forEach(fieldId => {
                const input = document.getElementById(fieldId);
                if (input) {
                    input.addEventListener('input', function() {
                        validateField(fieldId);
                    });
                }
            });
        }

        // Fonction de validation de champ individuel
        function validateField(fieldId) {
            const value = document.getElementById(fieldId).value.trim();
            const errorElement = document.getElementById(`${fieldId}-error`);
            const today = new Date().toISOString().split('T')[0];

            switch(fieldId) {
                case 'id_partenaire':
                    if (!value) {
                        showError(fieldId, 'Veuillez sélectionner un partenaire.');
                        return false;
                    } else if (!validPartnerIds.includes(parseInt(value))) {
                        showError(fieldId, 'Le partenaire sélectionné n\'est pas valide.');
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
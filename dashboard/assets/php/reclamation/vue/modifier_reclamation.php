<?php
include_once '../config.php';

$db = config::getConnexion();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $query = $db->prepare('SELECT * FROM reclamation WHERE id_reclamation = :id');
    $query->execute(['id' => $id]);
    $reclamation = $query->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id_reclamation']);
    $type_reclamation = $_POST['type_reclamation'];
    $description = $_POST['description'];

    try {
        $query = $db->prepare('UPDATE reclamation SET type_reclamation = :type, description = :desc WHERE id_reclamation = :id');
        $query->execute([
            'type' => $type_reclamation,
            'desc' => $description,
            'id' => $id
        ]);

        header('Location: notifications.php');
        exit();

    } catch (Exception $e) {
        die('Erreur : ' . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier Réclamation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 50px;
            max-width: 600px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #343a40;
        }

        .btn-primary {
            width: 100%;
        }

        /* Style pour les messages d'erreur */
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }

        /* Style pour les champs invalides */
        .invalid-field {
            border-color: #dc3545 !important;
        }

        /* Dark mode styles */
        [data-theme="dark"] body {
            background-color: #121212;
            color: #f8f9fa;
        }

        [data-theme="dark"] .container {
            background-color: #1e1e1e;
            border: 1px solid #444;
        }

        [data-theme="dark"] h2 {
            color: #f8f9fa;
        }

        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: #2d2d2d;
            color: #f8f9fa;
            border-color: #444;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="text-center mb-4">Modifier une Réclamation</h2>
        <form method="POST" action="modifier_reclamation.php" id="reclamationForm">
            <input type="hidden" name="id_reclamation" value="<?php echo $id; ?>">

            <div class="mb-3">
                <label for="type_reclamation" class="form-label">Type de Réclamation :</label>
                <select name="type_reclamation" id="type_reclamation" class="form-control">
                    <option value="">-- Sélectionner --</option>
                    <option value="Conduite" <?php if ($reclamation['type_reclamation'] == 'Conduite')
                        echo 'selected'; ?>>Conduite</option>
                    <option value="Paiement" <?php if ($reclamation['type_reclamation'] == 'Paiement')
                        echo 'selected'; ?>>Paiement</option>
                    <option value="Comportement" <?php if ($reclamation['type_reclamation'] == 'Comportement')
                        echo 'selected'; ?>>Comportement</option>
                    <option value="Autre" <?php if ($reclamation['type_reclamation'] == 'Autre')
                        echo 'selected'; ?>>Autre
                    </option>
                </select>
                <div id="typeError" class="error-message">Veuillez sélectionner un type de réclamation.</div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description :</label>
                <textarea name="description" id="description" class="form-control"
                    rows="3"><?php echo htmlspecialchars($reclamation['description']); ?></textarea>
                <div id="descError" class="error-message">Veuillez entrer une description.</div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Enregistrer</button>
            <a href="notifications.php" class="btn btn-secondary w-100 mt-2">Retour</a>
        </form>
    </div>

    <script>
        // Contrôle de saisie JavaScript
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('reclamationForm');
            const typeSelect = document.getElementById('type_reclamation');
            const descriptionTextarea = document.getElementById('description');
            const typeError = document.getElementById('typeError');
            const descError = document.getElementById('descError');

            // Validation à la soumission
            form.addEventListener('submit', function (e) {
                let isValid = true;

                // Validation du type
                if (typeSelect.value === '') {
                    typeError.style.display = 'block';
                    typeSelect.classList.add('invalid-field');
                    isValid = false;
                } else {
                    typeError.style.display = 'none';
                    typeSelect.classList.remove('invalid-field');
                }

                // Validation de la description
                if (descriptionTextarea.value.trim() === '') {
                    descError.style.display = 'block';
                    descriptionTextarea.classList.add('invalid-field');
                    isValid = false;
                } else {
                    descError.style.display = 'none';
                    descriptionTextarea.classList.remove('invalid-field');
                }

                if (!isValid) {
                    e.preventDefault();
                }
            });

            // Validation en temps réel
            typeSelect.addEventListener('change', function () {
                if (this.value !== '') {
                    typeError.style.display = 'none';
                    this.classList.remove('invalid-field');
                }
            });

            descriptionTextarea.addEventListener('input', function () {
                if (this.value.trim() !== '') {
                    descError.style.display = 'none';
                    this.classList.remove('invalid-field');
                }
            });
        });

        // Intégration avec le thème du dashboard
        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme || 'light');
        }

        window.addEventListener('DOMContentLoaded', function () {
            if (window.parent !== window) {
                window.parent.postMessage({ type: 'getTheme' }, '*');
            } else {
                applyTheme(localStorage.getItem('theme'));
            }
        });

        window.addEventListener('message', function (event) {
            if (event.data.type === 'themeChange') {
                applyTheme(event.data.theme);
            }
        });
    </script>
</body>

</html>
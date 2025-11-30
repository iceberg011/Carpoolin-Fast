<?php
include_once '../controller/NotificationController.php';
if (!isset($_GET['id'])) {
    die("ID de la réclamation manquant.");
}

$id = $_GET['id'];
$controller = new ReclamationController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statut = $_POST['statut'];
    $commentaire = $_POST['commentaire'];

    $controller->repondreReclamation($id, $statut, $commentaire);

    header("Location: notifications.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Répondre à une Réclamation</title>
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
            margin-bottom: 20px;
        }

        .btn-primary,
        .btn-secondary {
            width: 100%;
        }

        /* Styles pour les messages d'erreur */
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }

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

        [data-theme="dark"] .error-message {
            color: #ff6b6b;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Répondre à la réclamation #
            <?= htmlspecialchars($id) ?>
        </h2>

        <form method="POST" id="responseForm">
            <div class="mb-3">
                <label for="statut" class="form-label">Statut :</label>

                
                <select name="statut" id="statut" class="form-control">
                    <option value="">-- Sélectionner --</option>
                    <option value="traité">traité</option>
                </select>



                <div id="statutError" class="error-message">Veuillez sélectionner un statut.</div>
            </div>

            <div class="mb-3">
                <label for="commentaire" class="form-label">Commentaire :</label>
                <textarea name="commentaire" id="commentaire" class="form-control" rows="4"></textarea>
                <div id="commentaireError" class="error-message">Veuillez entrer un commentaire.</div>
            </div>

            <button type="submit" class="btn btn-primary">Envoyer la réponse</button>
            <a href="notifications.php" class="btn btn-secondary mt-2">Retour</a>
        </form>
    </div>

    <script>
        // Contrôle de saisie JavaScript
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('responseForm');
            const statutSelect = document.getElementById('statut');
            const commentaireTextarea = document.getElementById('commentaire');
            const statutError = document.getElementById('statutError');
            const commentaireError = document.getElementById('commentaireError');

            // Validation à la soumission
            form.addEventListener('submit', function (e) {
                let isValid = true;

                // Validation du statut
                if (statutSelect.value === '') {
                    statutError.style.display = 'block';
                    statutSelect.classList.add('invalid-field');
                    isValid = false;
                } else {
                    statutError.style.display = 'none';
                    statutSelect.classList.remove('invalid-field');
                }

                // Validation du commentaire
                if (commentaireTextarea.value.trim() === '') {
                    commentaireError.style.display = 'block';
                    commentaireTextarea.classList.add('invalid-field');
                    isValid = false;
                } else {
                    commentaireError.style.display = 'none';
                    commentaireTextarea.classList.remove('invalid-field');
                }

                if (!isValid) {
                    e.preventDefault();
                }
            });

            // Validation en temps réel
            statutSelect.addEventListener('change', function () {
                if (this.value !== '') {
                    statutError.style.display = 'none';
                    this.classList.remove('invalid-field');
                }
            });

            commentaireTextarea.addEventListener('input', function () {
                if (this.value.trim() !== '') {
                    commentaireError.style.display = 'none';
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
<?php
require_once 'badword_filter.php';
require_once 'badword_filter.php';
session_start();
require_once(__DIR__ . 'dashboard/messagerie/Controller/QuestionController.php');
require_once(__DIR__ . 'dashboard/messagerie/Model/QuestionModel.php');
require_once(__DIR__ . 'dashboard/messagerie/badword_filter.php');

$controller = new QuestionController();
$id = $_GET['id'] ?? null;
$question = $controller->showQuestion($id);

if (!$question) {
    $_SESSION['error'] = "Question introuvable";
    header('Location: questions.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $questionText = trim($_POST['question_text'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Server-side validation
    if (empty($questionText) || empty($description)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires";
        $_SESSION['old_question'] = $questionText;
        $_SESSION['old_description'] = $description;
        header("Location: edit_question.php?id=$id");
        exit;
    }

    // Check for bad words
    if (BadWordFilter::containsBadWords($questionText) || BadWordFilter::containsBadWords($description)) {
        $_SESSION['error'] = "Le contenu contient un langage inapproprié";
        $_SESSION['old_question'] = $questionText;
        $_SESSION['old_description'] = $description;
        header("Location: edit_question.php?id=$id");
        exit;
    }

    // Filter and process
    $filteredQuestion = BadWordFilter::filterBadWords($questionText);
    $filteredDescription = BadWordFilter::filterBadWords($description);

    $questionModel = new QuestionModel();
    $questionModel->setUserId($_SESSION['user_id'] ?? 1);
    $questionModel->setQuestionText($filteredQuestion);
    $questionModel->setDescription($filteredDescription);

    if ($controller->updateQuestion($questionModel, $id)) {
        $_SESSION['success'] = "Question mise à jour avec succès!";
        header('Location: questions.php');
        exit;
    } else {
        $_SESSION['error'] = "Erreur lors de la mise à jour";
        header("Location: edit_question.php?id=$id");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la question</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .error { color: red; margin-bottom: 15px; }
        .success { color: green; margin-bottom: 15px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0 15px; box-sizing: border-box; }
        button { background: #007bff; color: white; border: none; padding: 10px 15px; cursor: pointer; }
        button:hover { background: #0056b3; }
        a.button { display: inline-block; background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; }
        a.button:hover { background: #5a6268; }
        .error-popup {
            position: relative; display: inline-block; margin-top: 5px; padding: 10px 20px;
            color: #721c24; background-color: #f8d7da; border: 2px solid #f5c6cb;
            border-radius: 20px; font-size: 0.9em; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            animation: fadeIn 0.3s ease-in-out;
        }
        .error-popup::before {
            content: ""; position: absolute; bottom: 100%; left: 50%;
            transform: translateX(-50%); border: 10px solid transparent;
            border-bottom-color: #f8d7da;
        }
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.forms["editQuestionForm"];

        function showErrorForField(fieldName, message) {
            const label = document.querySelector("label[for='" + fieldName + "']");
            if (!label) return;
            let errorElem = label.nextElementSibling;
            if (errorElem && errorElem.classList.contains('error-popup')) {
                errorElem.innerText = message;
            } else {
                errorElem = document.createElement('div');
                errorElem.className = 'error-popup';
                errorElem.innerText = message;
                label.insertAdjacentElement('afterend', errorElem);
            }
        }

        function removeErrorForField(fieldName) {
            const label = document.querySelector("label[for='" + fieldName + "']");
            if (!label) return;
            let errorElem = label.nextElementSibling;
            if (errorElem && errorElem.classList.contains('error-popup')) {
                errorElem.remove();
            }
        }

        form.addEventListener("submit", function(e) {
            let valid = true;
            const questionText = form['question_text'].value.trim();
            const description = form['description'].value.trim();

            if (questionText === "") {
                showErrorForField('question_text', "Veuillez saisir le titre de la question");
                valid = false;
            } else {
                removeErrorForField('question_text');
            }
            if (description === "") {
                showErrorForField('description', "Veuillez saisir la description");
                valid = false;
            } else {
                removeErrorForField('description');
            }
            if (!valid) {
                e.preventDefault();
                return false;
            }
            return true;
        });

        form['question_text'].addEventListener('input', function(){
            if (this.value.trim() !== "") {
                removeErrorForField('question_text');
            }
        });
        form['description'].addEventListener('input', function(){
            if (this.value.trim() !== "") {
                removeErrorForField('description');
            }
        });
    });
    </script>
</head>
<body>
    <h1>Modifier la question</h1>

    <?php if (isset($_SESSION['error'])): ?>
require_once 'badword_filter.php';
        <div class="error"><?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
require_once 'badword_filter.php';
    <?php endif; ?>
require_once 'badword_filter.php';
    <?php if (isset($_SESSION['success'])): ?>
require_once 'badword_filter.php';
        <div class="success"><?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
require_once 'badword_filter.php';
    <?php endif; ?>
require_once 'badword_filter.php';

    <form method="POST" name="editQuestionForm">
        <label for="question_text">Titre de la question :</label>
        <input type="text" name="question_text" value="<?= htmlspecialchars($_SESSION['old_question'] ?? $question['question_text']) ?>">

        <label for="description">Description :</label>
        <textarea name="description" rows="5"><?= htmlspecialchars($_SESSION['old_description'] ?? $question['description']) ?></textarea>

        <button type="submit">Modifier</button>
        <a href="questions.php" class="button">Annuler</a>
    </form>
</body>
</html>
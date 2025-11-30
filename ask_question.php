<?php
require_once 'badword_filter.php';
session_start();
require_once(__DIR__ . 'dashboard/assets/php/messagerie/Controller/QuestionController.php');
require_once(__DIR__ . 'dashboard/assets/php/messagerie/Model/QuestionModel.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $questionText = trim($_POST['question_text'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Server-side validation
    if (empty($questionText) || empty($description)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires";
        $_SESSION['old_question'] = $questionText;
        $_SESSION['old_description'] = $description;
        header('Location: ask_question.php');
        exit;
    }

    // Check for bad words
    if (BadWordFilter::containsBadWords($questionText) || BadWordFilter::containsBadWords($description)) {
        $_SESSION['error'] = "Le contenu contient un langage inapproprié";
        $_SESSION['old_question'] = $questionText;
        $_SESSION['old_description'] = $description;
        header('Location: ask_question.php');
        exit;
    }

    // File upload handling
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxFileSize = 5 * 1024 * 1024; // 5MB
    $uploadDir = __DIR__ . '/../../uploads/';
    
    // Create uploads directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Process uploaded file
    $attachment = [];
    if (!empty($_FILES['attachment']['name'])) {
        $fileName = $_FILES['attachment']['name'];
        $fileType = $_FILES['attachment']['type'];
        $fileSize = $_FILES['attachment']['size'];
        $fileError = $_FILES['attachment']['error'];
        $fileTmpName = $_FILES['attachment']['tmp_name'];
        
        // Validate file
        if ($fileError !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "Erreur lors du téléchargement du fichier";
            header('Location: ask_question.php');
            exit;
        }
        
        if (!in_array($fileType, $allowedTypes)) {
            $_SESSION['error'] = "Seules les images JPG, PNG et GIF sont autorisées";
            header('Location: ask_question.php');
            exit;
        }
        
        if ($fileSize > $maxFileSize) {
            $_SESSION['error'] = "Fichier trop volumineux. Taille maximale: 5MB";
            header('Location: ask_question.php');
            exit;
        }
        
        // Generate unique filename
        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = uniqid('att_', true) . '.' . $fileExt;
        $filePath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($fileTmpName, $filePath)) {
            $attachment = [
                'file_name' => $fileName,
                'file_path' => $filePath,
                'file_type' => $fileType,
                'file_size' => $fileSize
            ];
        } else {
            $_SESSION['error'] = "Erreur lors de l'enregistrement du fichier";
            header('Location: ask_question.php');
            exit;
        }
    }

    // Create and save question
    $question = new QuestionModel();
    $question->setUserId($_SESSION['user_id'] ?? 1);
    $question->setQuestionText($questionText);
    $question->setDescription($description);
    
    if (!empty($attachment)) {
        $question->addAttachment(
            $attachment['file_name'],
            $attachment['file_path'],
            $attachment['file_type'],
            $attachment['file_size']
        );
    }

    $controller = new QuestionController();
    if ($controller->addQuestion($question)) {
        $_SESSION['success'] = "Question ajoutée avec succès!";
        header('Location: questions.php');
        exit;
    } else {
        $_SESSION['error'] = "Erreur lors de l'ajout de la question";
        header('Location: ask_question.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Poser une question</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .error { color: red; margin-bottom: 15px; }
        .success { color: green; margin-bottom: 15px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0 15px; box-sizing: border-box; }
        button { background: #007bff; color: white; border: none; padding: 10px 15px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .file-upload { margin: 15px 0; }
        .file-preview { margin: 10px 0; }
        .file-preview img { max-width: 200px; max-height: 200px; border: 1px solid #ddd; border-radius: 4px; padding: 5px; }
        .remove-file { background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-top: 5px; }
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
</head>
<body>
    <h1>Poser une nouvelle question</h1>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <form method="POST" name="questionForm" enctype="multipart/form-data">
        <label for="question_text">Titre de la question :</label>
        <input type="text" name="question_text" id="question_text" value="<?= htmlspecialchars($_SESSION['old_question'] ?? '') ?>">

        <label for="description">Description :</label>
        <textarea name="description" id="description" rows="5"><?= htmlspecialchars($_SESSION['old_description'] ?? '') ?></textarea>

        <div class="file-upload">
            <label for="attachment">Image (optionnelle) :</label>
            <input type="file" name="attachment" id="attachment" accept="image/*">
            <div class="file-preview" id="filePreview"></div>
        </div>

        <button type="submit">Envoyer</button>
    </form>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.forms["questionForm"];
        const attachmentInput = document.getElementById("attachment");
        const filePreview = document.getElementById("filePreview");

        // File preview functionality
        attachmentInput.addEventListener("change", function(e) {
            filePreview.innerHTML = '';
            
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    filePreview.appendChild(img);
                    
                    const removeBtn = document.createElement("button");
                    removeBtn.className = "remove-file";
                    removeBtn.textContent = "Supprimer l'image";
                    removeBtn.onclick = function(e) {
                        e.preventDefault();
                        filePreview.innerHTML = "";
                        attachmentInput.value = "";
                    };
                    filePreview.appendChild(removeBtn);
                };
                
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Form validation
        form.addEventListener("submit", function(e) {
            let valid = true;
            const questionText = document.getElementById("question_text");
            const description = document.getElementById("description");

            if (!questionText.value.trim()) {
                showErrorForField("question_text", "Veuillez saisir le titre de la question");
                valid = false;
            } else {
                removeErrorForField("question_text");
            }

            if (!description.value.trim()) {
                showErrorForField("description", "Veuillez saisir la description");
                valid = false;
            } else {
                removeErrorForField("description");
            }

            if (!valid) {
                e.preventDefault();
            }
        });

        function showErrorForField(fieldName, message) {
            const field = document.getElementById(fieldName);
            let errorElem = field.nextElementSibling;
            
            if (!errorElem || !errorElem.classList.contains("error-popup")) {
                errorElem = document.createElement("div");
                errorElem.className = "error-popup";
                field.parentNode.insertBefore(errorElem, field.nextSibling);
            }
            
            errorElem.textContent = message;
        }

        function removeErrorForField(fieldName) {
            const field = document.getElementById(fieldName);
            let errorElem = field.nextElementSibling;
            
            if (errorElem && errorElem.classList.contains("error-popup")) {
                errorElem.remove();
            }
        }
    });
    </script>
</body>
</html>
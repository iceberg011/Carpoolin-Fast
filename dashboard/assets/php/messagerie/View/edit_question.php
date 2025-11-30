<?php

session_start();
require_once(__DIR__ . '/../Controller/QuestionController.php');
require_once(__DIR__ . '/../Model/QuestionModel.php');


$controller = new QuestionController();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $question = $controller->showQuestion($id);
    if (!$question) die("Question introuvable");

} else {
    die("ID non fourni");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log('POST data: ' . print_r($_POST, true));
    if (empty($_POST['question_text']) || empty($_POST['description'])) {
        $error = "Erreur : Les champs question et description sont requis.";
    } else {
        $model = new QuestionModel();
        $model->setQuestionText($_POST['question_text']);
        $model->setDescription($_POST['description']);
        $model->setUserId(1);
        
        if ($controller->updateQuestion($model, $id)) {
            header('Location: Rtl.php');
            exit;
        } else {
            $error = "Erreur lors de la modification";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Question</title>
    <style>
        body { font-family: 'Roboto', sans-serif; padding: 20px; }
        .edit-form { max-width: 600px; margin: 0 auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 500; }
        input[type="text"], textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        textarea { min-height: 100px; }
        .submit-btn { background-color: #4e73df; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; }
        .error { color: #e74a3b; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="edit-form">
        <h1>Modifier Question</h1>
        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Question:</label>
                <input type="text" name="question_text" value="<?= htmlspecialchars($question['question_text']) ?>" required>
            </div>
            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" required><?= htmlspecialchars($question['description']) ?></textarea>
            </div>
            <button type="submit" class="submit-btn">Mettre à jour</button>
        </form>
    </div>
</body>
</html>
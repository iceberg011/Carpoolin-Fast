<?php
require_once(__DIR__ . '/../Controller/AnswerController.php');


$answerController = new AnswerController();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_text'])) {
    $replyId = (int)$_POST['reply_id'];
    $newText = $_POST['reply_text'];
    
    if ($answerController->processReplyUpdate($replyId, $newText)) {
        header('Location: Rtl.php');
        exit;
    } else {
        $error = "Failed to update reply";
    }
}

// Get reply data for editing
if (isset($_GET['id'])) {
    $replyId = (int)$_GET['id'];
    $reply = $answerController->showEditReplyForm($replyId);
    
    if (!$reply) {
        die("Reply not found");
    }
} else {
    die("Reply ID not specified");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Réponse</title>
    <style>
        body { font-family: 'Roboto', sans-serif; padding: 20px; background-color: #f8f9fa; }
        .edit-form { max-width: 600px; margin: 0 auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 500; }
        textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; min-height: 100px; }
        .submit-btn { background-color: #4e73df; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; }
        .error { color: #e74a3b; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="edit-form">
        <h1>Modifier Réponse</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="reply_id" value="<?= $reply['id_reponse'] ?>">
            <div class="form-group">
                <label>Réponse:</label>
                <textarea name="reply_text" required><?= htmlspecialchars($reply['reponse_text']) ?></textarea>
            </div>
            <button type="submit" class="submit-btn">Mettre à jour</button>
            <a href="Rtl.php" style="margin-left: 10px;">Annuler</a>
        </form>
    </div>
</body>
</html>
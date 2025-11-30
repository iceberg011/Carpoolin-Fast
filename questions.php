<?php
session_start();
require_once(__DIR__ . 'dashboard/assets/php/messagerie/Controller/QuestionController.php');
require_once(__DIR__ . 'dashboard/assets/php/messagerie/Controller/AnswerController.php');
require_once(__DIR__ . 'badword_filter.php');

$questionController = new QuestionController();
$questions = $questionController->listQuestions();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Questions de la communauté</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .question { margin-bottom: 30px; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .question h3 { margin-top: 0; color: #2c3e50; }
        .question p { color: #333; line-height: 1.6; }
        .question small { color: #777; font-size: 0.9em; }
        .question-attachments { margin-top: 15px; }
        .question-attachments img { max-width: 100%; max-height: 300px; border: 1px solid #ddd; border-radius: 4px; }
        .error { color: #e74c3c; margin-bottom: 15px; }
        .success { color: #2ecc71; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>Questions de la communauté</h1>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="questions-list">
        <?php foreach ($questions as $question): 
            $attachments = $questionController->getQuestionAttachments($question['id_question']);
        ?>
            <div class="question">
                <h3><?= htmlspecialchars(BadWordFilter::filterBadWords($question['question_text'])) ?></h3>
                <p><?= nl2br(htmlspecialchars(BadWordFilter::filterBadWords($question['description']))) ?></p>
                
                <?php if (!empty($attachments)): ?>
                    <div class="question-attachments">
                        <?php foreach ($attachments as $attachment): ?>
                            <img src="/uploads/<?= basename($attachment['file_path']) ?>" 
                                 alt="<?= htmlspecialchars($attachment['file_name']) ?>">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <small>Posté par User <?= $question['id_utilisateur'] ?> le <?= $question['created_at'] ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
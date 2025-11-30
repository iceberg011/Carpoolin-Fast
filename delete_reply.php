<?php
require_once(__DIR__ . 'dashboard/messagerie/Controller/AnswerController.php');

if (isset($_GET['id'])) {
    $controller = new AnswerController();
    $controller->deleteReply((int)$_GET['id']);
}

// Redirect back to question
header('Location: replies.php?id=' . (int)$_GET['question_id']);
exit;
?>
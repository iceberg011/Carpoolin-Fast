<?php
require_once(__DIR__ . 'dashboard/messagerie/Controller/QuestionController.php');

if (isset($_GET['id'])) {
    $controller = new QuestionController();
    $controller->deleteQuestion((int)$_GET['id']);
}

// Redirect back to questions list
header('Location: questions.php');
exit;
?>
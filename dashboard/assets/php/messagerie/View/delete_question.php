<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '../controller/QuestionController.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '../controller/AnswerController.php');

// Debug output
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // First delete all replies
    $answerController = new AnswerController();
    $answerController->deleteRepliesByQuestionId($id);
    
    // Then delete the question
    $questionController = new QuestionController();
    
    if ($questionController->deleteQuestion($id)) {
        header('Location: Rtl.php');
        exit;
    } else {
        // Get more detailed error information
        $errorInfo = $questionController->getLastError();
        die("Erreur lors de la suppression: " . $errorInfo);
    }
} else {
    die("ID non fourni");
}
?>
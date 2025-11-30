<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '../Controller/AnswerController.php');

if (isset($_GET['id'])) {
    $replyId = (int)$_GET['id'];S
    $answerController = new AnswerController();
    
    if ($answerController->deleteReply($replyId)) {
        header('Location: Rtl.php');
        exit;
    } else {
        die("Failed to delete reply");
    }
} else {
    die("Reply ID not specified");
}
?>
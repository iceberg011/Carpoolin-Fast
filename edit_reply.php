<?php
require_once 'badword_filter.php';
require_once 'badword_filter.php';
session_start();
require_once(__DIR__ . 'dashboard/assets/php/messagerie/Controller/AnswerController.php');
require_once(__DIR__ . 'badword_filter.php');

$controller = new AnswerController();
$replyId = $_GET['id'] ?? null;
$reply = $controller->getReplyById($replyId);

if (!$reply) {
    $_SESSION['error'] = "Réponse introuvable";
    header('Location: questions.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newReplyText = trim($_POST['new_reply_text'] ?? '');
    $questionId = (int)$_POST['question_id'];

    // Validation
    if (empty($newReplyText)) {
        $errors[] = "La réponse ne peut pas être vide";
    } elseif (strlen($newReplyText) < 10) {
        $errors[] = "La réponse doit contenir au moins 10 caractères";
    }

    // Check for bad words
    if (BadWordFilter::containsBadWords($newReplyText)) {
        $errors[] = "Le contenu contient un langage inapproprié";
    }

    if (empty($errors)) {
        // Filter and process
        $filteredText = BadWordFilter::filterBadWords($newReplyText);

        if ($controller->processReplyUpdate($replyId, $filteredText)) {
            $_SESSION['success'] = "Réponse mise à jour avec succès!";
            header("Location: replies.php?id=$questionId");
            exit;
        } else {
            $errors[] = "Erreur lors de la mise à jour";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="utf-8">
    <title>Modifier la Réponse | GetRider</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/uikit.min.css">
    <link rel="stylesheet" href="../../assets/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <script>
    function validateEditReply() {
        const replyText = document.forms["editReplyForm"]["new_reply_text"].value.trim();
        document.getElementById('edit-reply-error').textContent = '';
        
        if (replyText.length < 10) {
            document.getElementById('edit-reply-error').textContent = 'Minimum 10 caractères';
            return false;
        }
        return true;
    }
    </script>
</head>
<body class="page-blog-post">
    <div id="page-preloader"><span class="spinner border-t_second_b border-t_prim_a"></span></div>

    <div class="page-wrapper">
        <header class="page-header">
            <div class="page-header__scroll" data-uk-sticky>
                <div class="uk-container">
                    <div class="page-header__inner">
                        <div class="page-header__logo">
                            <div class="logo"><a class="logo__link" href="index.html"><img class="logo__img" src="../../assets/img/logo.png" alt="GetRider"></a></div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="page-main">
            <div class="uk-container uk-margin-top">
                <h1>Modifier la Réponse</h1>
                
                <?php if (!empty($errors)): ?>
require_once 'badword_filter.php';
                    <div class="uk-alert uk-alert-danger">
                        <ul class="uk-list">
                            <?php foreach ($errors as $error): ?>
require_once 'badword_filter.php';
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
require_once 'badword_filter.php';
                        </ul>
                    </div>
                <?php endif; ?>
require_once 'badword_filter.php';

                <form method="POST" name="editReplyForm" onsubmit="return validateEditReply()">
                    <input type="hidden" name="question_id" value="<?= $reply['id_question'] ?>">
                    
                    <div class="uk-margin">
                        <label class="uk-form-label">Réponse*</label>
                        <textarea class="uk-textarea" name="new_reply_text" rows="5" required><?= 
                            htmlspecialchars($_POST['new_reply_text'] ?? $reply['reponse_text']) 
                        ?></textarea>
                        <div id="edit-reply-error" class="uk-text-danger"></div>
                    </div>
                    
                    <button type="submit" class="uk-button uk-button-danger uk-margin-top">Mettre à jour</button>
                    <a href="replies.php?id=<?= $reply['id_question'] ?>" class="uk-button uk-button-default">Annuler</a>
                </form>
            </div>
        </main>
    </div>

    <script src="../../assets/js/jquery.min.js"></script>
    <script src="../../assets/js/uikit.min.js"></script>
    <script src="../../assets/js/uikit-icons.min.js"></script>
    <script>
        $(window).on('load', function() {
            $('#page-preloader').fadeOut('slow');
        });
    </script>
</body>
</html>
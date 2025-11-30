<?php
require_once 'badword_filter.php';

session_start();
require_once(__DIR__ . 'dashboard/assets/php/messagerie/Controller/AnswerController.php');
require_once(__DIR__ . 'dashboard/assets/php/messagerie/Model/AnswerModel.php');
require_once(__DIR__ . 'badword_filter.php');

if (!isset($_GET['id'])) {
    die("Question non trouvée");
}

$questionId = (int)$_GET['id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $responseText = trim($_POST['response_text'] ?? '');

    // Validation
    if (empty($responseText)) {
        $errors[] = "La réponse ne peut pas être vide";
    } elseif (strlen($responseText) < 10) {
        $errors[] = "La réponse doit contenir au moins 10 caractères";
    }

    // Check for bad words
    if (BadWordFilter::containsBadWords($responseText)) {
        $errors[] = "Le contenu contient un langage inapproprié";
    }

    if (empty($errors)) {
        // Filter and process
        $filteredText = BadWordFilter::filterBadWords($responseText);

        $reply = new AnswerModel();
        $reply->setUserId($_SESSION['user_id'] ?? 1);
        $reply->setQuestionId($questionId);
        $reply->setReplyText($filteredText);

        $controller = new AnswerController();
        if ($controller->addReply($reply)) {
            $_SESSION['success'] = "Réponse ajoutée avec succès!";
            header("Location: replies.php?id=$questionId");
            exit;
        } else {
            $errors[] = "Erreur lors de l'enregistrement de la réponse";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="utf-8">
    <title>Poster une Réponse | GetRider</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/uikit.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <script>
    function validateReplyForm() {
        const responseText = document.forms["replyForm"]["response_text"].value.trim();
        document.getElementById('response-error').textContent = '';
        
        if (responseText.length < 10) {
            document.getElementById('response-error').textContent = 'Minimum 10 caractères';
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
                <h1>Poster une Réponse</h1>
                
                <?php if (!empty($errors)): ?>
<!--require_once 'badword_filter.php';-->
                    <div class="uk-alert uk-alert-danger">
                        <ul class="uk-list">
                            <?php foreach ($errors as $error): ?>
<!--require_once 'badword_filter.php';-->
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
<!--require_once 'badword_filter.php';-->
                        </ul>
                    </div>
                <?php endif; ?>
<!--require_once 'badword_filter.php';-->

                <form method="POST" class="uk-form-stacked" name="replyForm" onsubmit="return validateReplyForm()">
                    <div class="uk-margin">
                        <label class="uk-form-label">Votre réponse*</label>
                        <textarea name="response_text" class="uk-textarea" rows="5" required><?= 
                            htmlspecialchars($_POST['response_text'] ?? '')
                        ?></textarea>
                        <div id="response-error" class="uk-text-danger"></div>
                    </div>
                    
                    <button type="submit" class="uk-button uk-button-danger">Envoyer</button>
                    <a href="replies.php?id=<?= $questionId ?>" class="uk-button uk-button-default">Annuler</a>
                </form>
            </div>
        </main>
    </div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/uikit.min.js"></script>
    <script src="assets/js/uikit-icons.min.js"></script>
    <script>
        $(window).on('load', function() {
            $('#page-preloader').fadeOut('slow');
        });
    </script>
</body>
</html>
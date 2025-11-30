<?php
require_once(__DIR__ . 'dashboard/assets/php/messagerie/Controller/QnAController.php');
require_once(__DIR__ . 'dashboard/assets/php/messagerie/Controller/AnswerController.php');

if (!isset($_GET['id'])) {
    die("Question not found.");
}

$qnaController = new QnAController();
$answerController = new AnswerController();

$qna = $qnaController->getQuestionWithReplies((int)$_GET['id']);
$question = $qna['question'];
$replies = $qna['replies'];
?>

<!DOCTYPE html>
<html lang="zxx">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($question['question_text']) ?> | GetRider</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/uikit.min.css">
  <link rel="stylesheet" href="assets/css/all.min.css">
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body class="page-blog-post">
  <!-- Loader -->
  <div id="page-preloader"><span class="spinner border-t_second_b border-t_prim_a"></span></div>

  <div class="page-wrapper">
    <!-- Header (copy from 05_blog-post.html) -->
    <header class="page-header">
      <div class="page-header__scroll" data-uk-sticky>
        <div class="uk-container">
          <div class="page-header__inner">
            <div class="page-header__logo">
              <div class="logo"><a class="logo__link" href="index.html"><img class="logo__img" src="../../assets/img/logo.png" alt="GetRider"></a></div>
            </div>
            <div class="page-header__menu">
              <nav class="page-nav" data-uk-navbar>
                <!-- Your navigation menu here -->
              </nav>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main class="page-main">
      <div class="uk-container uk-margin-top">
        <!-- Question Section -->
        <div class="uk-card uk-card-default uk-card-body uk-margin-bottom">
          <h1 class="uk-card-title"><?= htmlspecialchars($question['question_text']) ?></h1>
          <p><?= htmlspecialchars($question['description']) ?></p>
          <div class="article-full__info">
            <div class="article-full__date">
              <i class="fas fa-calendar-alt"></i>
              <span><?= $question['created_at'] ?></span>
            </div>
          </div>
        </div>

        <!-- Reply Button -->
        <a href="reply_question.php?id=<?= $question['id_question'] ?>" 
           class="uk-button uk-button-danger uk-margin-bottom">
          <i class="fas fa-reply"></i> Post Reply
        </a>

        <!-- Replies List -->
        <h2>Answers</h2>
        <?php if (empty($replies)): ?>
          <p>No replies yet. Be the first to answer!</p>
        <?php else: ?>
          <?php foreach ($replies as $reply): ?>
            <div class="uk-card uk-card-default uk-card-body uk-margin-bottom">
              <p><?= htmlspecialchars($reply['reponse_text']) ?></p>
              <div class="article-full__info">
                <div class="article-full__date">
                  <i class="fas fa-calendar-alt"></i>
                  <span><?= $reply['created_at'] ?></span>
                </div>
              </div>
              
              <!-- Edit/Delete Buttons -->
              <div class="uk-margin-small-top">
                <a href="edit_reply.php?id=<?= $reply['id_reponse'] ?>" 
                   class="uk-button uk-button-small uk-button-primary">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="delete_reply.php?id=<?= $reply['id_reponse'] ?>&question_id=<?= $question['id_question'] ?>" 
                   class="uk-button uk-button-small uk-button-danger"
                   onclick="return confirm('Delete this reply?')">
                  <i class="fas fa-trash"></i> Delete
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </main>

    <!-- Footer (copy from 05_blog-post.html) -->
    <footer class="page-footer">
      <div class="uk-container">
        <div class="page-footer__inner">
          <!-- Your footer content -->
        </div>
      </div>
    </footer>
  </div>

  <!-- Scripts -->
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/uikit.min.js"></script>
  <script src="assets/js/uikit-icons.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
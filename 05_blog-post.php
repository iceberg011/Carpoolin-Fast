<?php
// Activation de l'affichage des erreurs
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Intégration du filtre de mot offensant
require_once 'badword_filter.php';

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'couvoiturage');
define('DB_USER', 'root');
define('DB_PASS', '');

// Établir la connexion PDO
try {
    $db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Échec de la connexion à la base de données : " . $e->getMessage());
}

// Tableau pour stocker questions/réponses
$questions = [];

// Set up upload directory
$uploadDir = __DIR__ . '/uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ajout question
    if (isset($_POST['add_question'])) {
        // Filtrage automatique des mauvais mots
        $questionText = BadWordFilter::filterBadWords(trim($_POST['question_text']));
        $description  = BadWordFilter::filterBadWords(trim($_POST['description']));

        // Handle file upload
        $attachmentPath = null;
        $attachmentName = null;
        if (!empty($_FILES['attachment']['name'])) {
          $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
          $maxFileSize = 5 * 1024 * 1024; // 5MB
      
          $fileType = $_FILES['attachment']['type'];
          $fileSize = $_FILES['attachment']['size'];
      
          if (in_array($fileType, $allowedTypes) && $fileSize <= $maxFileSize) {
              $fileExt = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
              $fileName = uniqid('att_', true) . '.' . $fileExt;
              $filePath = $uploadDir . $fileName;
      
              if (move_uploaded_file($_FILES['attachment']['tmp_name'], $filePath)) {
                  // ✅ Changement ici : chemin relatif
                  $attachmentPath = 'uploads/' . $fileName;
                  $attachmentName = $_FILES['attachment']['name'];
              }
          }
      }

        $stmt = $db->prepare("INSERT INTO question (id_utilisateur, question_text, description, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([1, $questionText, $description]);
        $questionId = $db->lastInsertId();
        
        // Save attachment if exists
        if ($attachmentPath) {
            $stmt = $db->prepare("INSERT INTO question_attachments (id_question, file_path, file_name) VALUES (?, ?, ?)");
            $stmt->execute([$questionId, $attachmentPath, $attachmentName]);
        }
        
        // Redirection pour éviter la resoumission du formulaire
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
    // Ajout réponse
    elseif (isset($_POST['add_reply'])) {
        // Filtrage automatique des mauvais mots
        $responseText = BadWordFilter::filterBadWords(trim($_POST['response_text']));

        $stmt = $db->prepare("INSERT INTO reponse_question (id_question, id_utilisateur, reponse_text, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$_POST['question_id'], 1, $responseText]);
        
        // Redirection pour éviter la resoumission du formulaire
        header("Location: " . $_SERVER['PHP_SELF'] . "#question-" . $_POST['question_id']);
        exit;
    }
    // Suppression question
    elseif (isset($_POST['delete_question'])) {
        $stmt = $db->prepare("DELETE FROM question WHERE id_question = ?");
        $stmt->execute([$_POST['question_id']]);
        $stmt = $db->prepare("DELETE FROM reponse_question WHERE id_question = ?");
        $stmt->execute([$_POST['question_id']]);
        
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
    // Modification question
    elseif (isset($_POST['update_question'])) {
        // Filtrage automatique des mauvais mots
        $questionText = BadWordFilter::filterBadWords(trim($_POST['question_text']));
        $description  = BadWordFilter::filterBadWords(trim($_POST['description']));

        $stmt = $db->prepare("UPDATE question SET question_text = ?, description = ? WHERE id_question = ?");
        $stmt->execute([$questionText, $description, $_POST['question_id']]);
        
        header("Location: " . $_SERVER['PHP_SELF'] . "#question-" . $_POST['question_id']);
        exit;
    }
    // Suppression réponse
    elseif (isset($_POST['delete_reply'])) {
        $stmt = $db->prepare("DELETE FROM reponse_question WHERE id_reponse = ?");
        $stmt->execute([$_POST['reply_id']]);
        
        header("Location: " . $_SERVER['PHP_SELF'] . "#question-" . $_POST['question_id']);
        exit;
    }
    // Modification réponse
    elseif (isset($_POST['update_reply'])) {
        // Filtrage automatique des mauvais mots
        $responseText = BadWordFilter::filterBadWords(trim($_POST['response_text']));

        $stmt = $db->prepare("UPDATE reponse_question SET reponse_text = ? WHERE id_reponse = ?");
        $stmt->execute([$responseText, $_POST['reply_id']]);
        
        header("Location: " . $_SERVER['PHP_SELF'] . "#question-" . $_POST['question_id']);
        exit;
    }
}

// Récupération des questions et réponses
try {
    $questions = $db->query("SELECT * FROM question ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($questions as &$question) {
        $stmt = $db->prepare("SELECT * FROM reponse_question WHERE id_question = ? ORDER BY created_at ASC");
        $stmt->execute([$question['id_question']]);
        $question['replies'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get attachments for each question
        $stmt = $db->prepare("SELECT * FROM question_attachments WHERE id_question = ?");
        $stmt->execute([$question['id_question']]);
        $question['attachments'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    unset($question);
} catch(PDOException $e) {
    error_log("Erreur base de données : " . $e->getMessage());
}
?>

<?php 
session_start();
//include 'assets/php/utilisateur/connection.php';

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Log errors to a file
ini_set('log_errors', 1);
ini_set('error_log', '../error_log.txt');

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST["email"]);
  $pass = trim($_POST["pass"]);

  try {
    $db = config::getConnexion();
    $query = $db->prepare("SELECT id_utilisateur, prenom, nom, email, mot_de_passe, telephone, type_utilisateur, profile_image FROM utilisateur WHERE email = :email");
    $query->execute(['email' => $email]);
    $user = $query->fetch();

    if ($user) {
      if ($user["mot_de_passe"] === $pass) {
        $_SESSION['user'] = [
          'id_utilisateur' => $user['id_utilisateur'],
          'prenom' => $user['prenom'],
          'nom' => $user['nom'],
          'email' => $user['email'],
          'telephone' => $user['telephone'],
          'type_utilisateur' => $user['type_utilisateur'],
          'avatar_image' => $user['profile_image'] ?? 'assets/img/profile/default.jpg'
        ];

        error_log("User logged in: " . $email . ", Avatar: " . $_SESSION['user']['avatar_image']);

        header("Location: profile.php");
        exit;
      } else {
        $erreur = "Incorrect password";
        error_log("Login failed for $email: Incorrect password");
      }
    } else {
      $erreur = "Email not found";
      error_log("Login failed: Email not found - $email");
    }
  } catch (Exception $e) {
    $erreur = "Error: " . $e->getMessage();
    error_log("Login error: " . $e->getMessage());
  }
}

if (!empty($erreur)) {
  echo "<p style='color: red; font-weight: bold;'>$erreur</p>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Blog Q&A | GetRider</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

  
  <link rel="stylesheet" href="assets/css/uikit.min.css">
  
  
  

  <meta content="Chernyh Mihail" name="author">
  <meta content="GetRider" name="description">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="HandheldFriendly" content="true">
  <meta name="format-detection" content="telephone=no">
  <meta content="IE=edge" http-equiv="X-UA-Compatible">
  
  <link rel="stylesheet" href="assets/css/all.min.css">
  <link rel="stylesheet" href="assets/css/datepicker.min.css">
  <link rel="stylesheet" href="assets/css/main.css">

  <style>
    :root {
      --primary:rgb(14, 209, 40);
      --primary-dark:rgb(12, 232, 19);
      --secondary: #2c3e50;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
      --light-gray: #e9ecef;
      --border-radius: 12px;
      --box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
      --transition: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--light);
      color: var(--dark);
      line-height: 1.6;
    }

    /* Loader */
    #page-preloader {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: #fff;
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .spinner {
      border: 5px solid rgba(68, 211, 105, 0.2);
      border-top: 5px solid var(--primary);
      border-radius: 50%;
      width: 50px; height: 50px;
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Header */
    .page-header {
      background: #fff;
      padding: 15px 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .page-header__container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      max-width: 1200px;
      margin: 0 auto;
    }
    .page-header__left img {
      height: 40px;
      transition: var(--transition);
    }
    .page-header__left img:hover {
      opacity: 0.9;
    }
    .page-header__nav ul {
      list-style: none;
      display: flex;
      gap: 25px;
    }
    .page-header__nav a {
      text-decoration: none;
      color: var(--dark);
      font-weight: 500;
      transition: var(--transition);
      position: relative;
    }
    .page-header__nav a:hover {
      color: var(--primary);
    }
    .page-header__nav a::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--primary);
      transition: var(--transition);
    }
    .page-header__nav a:hover::after {
      width: 100%;
    }
    .page-header__right a {
      background-color: var(--primary);
      color: #fff;
      padding: 10px 20px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .page-header__right a:hover {
      background-color: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(68, 211, 105, 0.3);
    }

    /* Banner */
    .section-banner {
      position: relative;
      height: 350px;
      margin-bottom: 50px;
      overflow: hidden;
    }
    .section-banner__bg {
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
    }
    .section-banner__bg img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .section-banner__overlay {
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: linear-gradient(to right, rgba(0,0,0,0.7), rgba(0,0,0,0.3));
      z-index: 1;
    }
    .section-banner__content {
      position: relative;
      z-index: 2;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: #fff;
      padding: 0 20px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .section-banner__content h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.8rem;
      margin-bottom: 15px;
      text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .section-banner__breadcrumb {
      display: flex;
      gap: 10px;
      font-size: 0.9rem;
    }
    .section-banner__breadcrumb a {
      color: #fff;
      text-decoration: none;
      transition: var(--transition);
    }
    .section-banner__breadcrumb a:hover {
      color: var(--primary);
    }
    .section-banner__breadcrumb span {
      opacity: 0.8;
    }

    /* Main Container */
    .main-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px 50px;
    }

    /* Articles Section */
    .articles-section {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-bottom: 50px;
    }

    .article-card {
      background: #fff;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      overflow: hidden;
      transition: var(--transition);
      position: relative;
    }

    .article-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
    }

    .article-image {
      width: 100%;
      height: 300px;
      object-fit: cover;
    }

    .article-content {
      padding: 20px;
      position: relative;
      padding-bottom: 60px; /* Space for the button */
    }

    .article-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: var(--secondary);
    }

    .article-text {
      color: var(--dark);
      margin-bottom: 20px;
      line-height: 1.7;
    }

    .article-text.collapsed {
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .read-more-btn {
      position: absolute;
      bottom: 20px;
      right: 20px;
      background-color: var(--primary);
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 20px;
      cursor: pointer;
      font-weight: 500;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .read-more-btn:hover {
      background-color: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(68, 211, 105, 0.3);
    }

    .read-more-btn i {
      transition: transform 0.3s ease;
    }

    .read-more-btn.expanded i {
      transform: rotate(180deg);
    }

    /* Section Title */
    .section-title {
      text-align: center;
      margin-bottom: 50px;
    }
    .section-title h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      color: var(--secondary);
      margin-bottom: 15px;
      position: relative;
      display: inline-block;
    }
    .section-title h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: var(--primary);
    }
    .section-title p {
      color: var(--gray);
      max-width: 700px;
      margin: 0 auto;
    }

    /* Cards */
    .card {
      background: #fff;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      overflow: hidden;
      margin-bottom: 30px;
      transition: var(--transition);
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
    }
    .card-header {
      padding: 20px;
      border-bottom: 1px solid var(--light-gray);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .card-header h3 {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 1.3rem;
    }
    .card-body {
      padding: 20px;
    }

    /* Forms */
    .form-group {
      margin-bottom: 20px;
    }
    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
    }
    .form-control {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid var(--light-gray);
      border-radius: var(--border-radius);
      font-family: inherit;
      font-size: 1rem;
      transition: var(--transition);
    }
    .form-control:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(68, 211, 105, 0.2);
    }
    textarea.form-control {
      min-height: 120px;
      resize: vertical;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 12px 24px;
      border: none;
      border-radius: 30px;
      font-family: inherit;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition);
      text-decoration: none;
    }
    .btn-primary {
      background-color: var(--primary);
      color: #fff;
    }
    .btn-primary:hover {
      background-color: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(68, 211, 105, 0.3);
    }
    .btn-secondary {
      background-color: var(--secondary);
      color: #fff;
    }
    .btn-secondary:hover {
      background-color: #1a252f;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(44, 62, 80, 0.3);
    }
    .btn-danger {
      background-color: #e74c3c;
      color: #fff;
    }
    .btn-danger:hover {
      background-color: #c0392b;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
    }
    .btn-sm {
      padding: 8px 16px;
      font-size: 0.9rem;
    }

    /* Q&A Items */
    .qna-item {
      margin-bottom: 30px;
      animation: fadeIn 0.5s ease-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .qna-header {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }
    .qna-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 15px;
      border: 2px solid var(--primary);
      padding: 2px;
    }
    .qna-user {
      flex: 1;
    }
    .qna-username {
      font-weight: 600;
      margin-bottom: 3px;
    }
    .qna-timestamp {
      font-size: 0.85rem;
      color: var(--gray);
    }
    .qna-actions {
      display: flex;
      gap: 10px;
    }
    .qna-content {
      margin-bottom: 15px;
      line-height: 1.7;
    }
    .qna-title {
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 10px;
      color: var(--secondary);
    }
    .qna-description {
      color: var(--dark);
    }

    /* Replies */
    .qna-replies {
      margin-top: 30px;
      padding-left: 30px;
      border-left: 3px solid var(--light-gray);
    }
    .reply-form {
      margin-top: 20px;
      padding: 20px;
      background: var(--light-gray);
      border-radius: var(--border-radius);
    }

    /* Modals */
    .modal {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 1000;
      opacity: 0;
      visibility: hidden;
      transition: var(--transition);
    }
    .modal.active {
      opacity: 1;
      visibility: visible;
    }
    .modal-content {
      background: #fff;
      border-radius: var(--border-radius);
      width: 90%;
      max-width: 600px;
      max-height: 90vh;
      overflow-y: auto;
      transform: translateY(-50px);
      transition: var(--transition);
    }
    .modal.active .modal-content {
      transform: translateY(0);
    }
    .modal-header {
      padding: 20px;
      border-bottom: 1px solid var(--light-gray);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .modal-header h3 {
      font-size: 1.3rem;
    }
    .modal-close {
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
      color: var(--gray);
      transition: var(--transition);
    }
    .modal-close:hover {
      color: var(--dark);
    }
    .modal-body {
      padding: 20px;
    }
    .modal-footer {
      padding: 20px;
      border-top: 1px solid var(--light-gray);
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    /* Error Messages */
    .error-message {
      color: #e74c3c;
      background-color: #fadbd8;
      padding: 15px;
      border-radius: var(--border-radius);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      animation: slideIn 0.3s ease-out;
    }
    @keyframes slideIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Validation Errors */
    .error-field {
      border-color: #e74c3c !important;
    }
    .error-text {
      color: #e74c3c;
      font-size: 0.85rem;
      margin-top: 5px;
      display: none;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 50px 20px;
    }
    .empty-state i {
      font-size: 3rem;
      color: var(--gray);
      margin-bottom: 20px;
    }
    .empty-state h3 {
      font-size: 1.5rem;
      margin-bottom: 10px;
      color: var(--secondary);
    }
    .empty-state p {
      color: var(--gray);
      max-width: 500px;
      margin: 0 auto 20px;
    }

    /* Question Image */
    .question-image {
      margin-top: 15px;
    }
    .question-image img {
      max-width: 100%;
      max-height: 400px;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      display: block;
      margin-top: 10px;
    }

    /* File Upload Styles */
    .file-preview {
      margin: 10px 0;
    }
    .file-preview img {
      max-width: 200px;
      max-height: 200px;
      border: 1px solid #ddd;
      border-radius: 4px;
      padding: 5px;
    }
    .remove-file {
      background: #e74c3c;
      color: white;
      border: none;
      padding: 5px 10px;
      border-radius: 4px;
      cursor: pointer;
      margin-top: 5px;
      display: inline-block;
    }
    .question-attachments img {
      max-width: 100%;
      max-height: 300px;
      border: 1px solid #ddd;
      border-radius: 4px;
      margin-top: 10px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .page-header {
        padding: 15px;
      }
      .page-header__nav {
        display: none;
      }
      .section-banner__content h1 {
        font-size: 2rem;
      }
      .section-title h2 {
        font-size: 1.8rem;
      }
      .qna-replies {
        padding-left: 15px;
      }
      .articles-section {
        grid-template-columns: 1fr;
      }
      
    }
  </style>
</head>
<body class="page-blog-post">
  <!-- Loader -->
  <div id="page-preloader"><span class="spinner"></span></div>

  <!-- Header -->
  <header class="page-header">
      <div class="page-header__scroll" data-uk-sticky>
        <div class="uk-container">
          <div class="page-header__inner">
            <div class="page-header__logo">
              <div class="logo"><a class="logo__link" href="index.html"><img class="logo__img" src="assets/img/logo.png" alt="GetRider"></a></div>
            </div>
            <div class="page-header__menu">
              <nav class="page-nav" data-uk-navbar="">
                <ul class="uk-navbar-nav">
                  <li><a href="mes_trajets.php"> <img src="assets/img/search.svg" data-uk-svg alt="search">Find a Ride</a>
                    <div class="uk-navbar-dropdown">
                      <ul class="uk-nav uk-navbar-dropdown-nav">
                        <li><a href="mes_trajets.php">Find a Ride</a></li>
                        <li><a href="02-search-2.php">Find a Ride Map</a></li>
                        <li><a href="02-search-3.php">Find a Ride Result</a></li>
                      </ul>
                    </div>
                  </li>
                  <li><a href="07_typography.php"> <img src="assets/img/car.svg" data-uk-svg alt="car">Offer a Ride</a></li>
                  <li><a href="03_blog-1.php"> <img src="assets/img/news-paper.svg" data-uk-svg alt="news-paper">News</a>
                    <div class="uk-navbar-dropdown">
                      <ul class="uk-nav uk-navbar-dropdown-nav">
                        <li><a href="03_blog-1.php">Blog list</a></li>
                        <li><a href="04_blog-2.php">Blog grid</a></li>
                        <li><a href="05_blog-post.php">Blog post</a></li>
                      </ul>
                    </div>
                  </li>
                  <li> <a href="06_contact.php"> <img src="assets/img/help2.svg" data-uk-svg alt="help2">Help</a></li>
                </ul>
              </nav>
            </div>






           <!--- <div class="page-header-sign"><a class="uk-button uk-button-danger" href="sign.php"><span>sign in/sign up</span></a></div>-->

               <!-- User Profile or Sign In -->
            <?php if ((isset($_SESSION['user']['prenom']) && isset($_SESSION['user']['nom']))): ?>
              <div class="page-header__user uk-inline">
                <button class="uk-button uk-button-default" type="button">
                  <img class="user-avatar" src="<?php echo htmlspecialchars($_SESSION['user']['avatar_image'] ?? 'assets/img/profile/default.jpg'); ?>" alt="User Avatar">
                  <span class="user-name"><?php echo htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']); ?></span>
                </button>
                <div class="uk-dropdown custom-dropdown" uk-dropdown="mode: click; pos: bottom-left">
                  <ul class="uk-nav uk-dropdown-nav">
                    <li>
                      <?php 
                      if (!empty($erreur)) {
                        echo "<div class='error-msg'>$erreur</div>";
                      }
                      if (isset($_SESSION['user']['type_utilisateur']) && $_SESSION['user']['type_utilisateur'] === 'admin') {
                        echo '<div class="dashboard-link"><a href="dashboard/Dashboard.php" class="btn">Go to Dashboard</a></div>';
                      }
                      ?>
                    </li>
                    <li><a href="settings_dashboard.php">Settings</a></li>
                    <li><a href="sign-out.php" class="logout-link">Logout</a></li>
                  </ul>
                </div>
              </div>
            <?php else: ?>
                            <div class="page-header__phone"><a class="uk-button uk-button-danger" href="tel:21629052284"> <img src="assets/img/call.svg" alt="call" data-uk-svg><span>+216 29 052 222</span></a></div>

              <div class="page-header-sign">

                <a class="uk-button uk-button-default" href="sign.php">
                  <span>Sign In / Sign Up</span>
                </a>
              </div>
            <?php endif; ?>











            <div class="page-header__btn"> <a class="uk-button uk-button-danger" href="#offcanvas" data-uk-toggle data-uk-icon="menu"></a></div>
          </div>
        </div>
      </div>
    </header>





  <!-- Banner -->
  <div class="section-banner">
    <div class="section-banner__bg">
      <img src="assets/img/img-banner-blog-3.jpg" alt="img-banner">
    </div>
    <div class="section-banner__overlay"></div>
    <div class="section-banner__content">
      <h1>Making Car Rides Easier &amp; Simple</h1>
      <div class="section-banner__breadcrumb">
        <a href="home.html">Home</a>
        <span>/</span>
        <a href="04_blog-2.html">Our blog</a>
        <span>/</span>
        <span>News post</span>
      </div>
    </div>
  </div>
























































  <!-- Main Content -->
  <div class="main-container">
    <!-- Articles Section -->
    <div class="articles-section">
      <!-- Article 1: Culture of Carpooling -->
      <div class="article-card">
        <img src="assets/img/carpool-culture.jpg" alt="Carpool Culture" class="article-image">
        <div class="article-content">
          <h3 class="article-title">The Culture of Carpooling</h3>
          <div class="article-text collapsed" id="article1-text">
            <p>Carpooling is more than just sharing rides - it's a cultural movement that brings people together. In many cities around the world, carpooling has become a way of life, reducing traffic congestion and carbon emissions while fostering social connections.</p>
            <p>The culture of carpooling emphasizes trust, cooperation, and sustainability. Regular carpoolers often form close-knit communities, sharing not just rides but also stories, music playlists, and even snacks. This shared experience creates bonds between people who might otherwise never meet.</p>
            <p>In some countries, carpooling has deep cultural roots. For example, in France, "covoiturage" is a well-established practice with dedicated lanes on highways. In the U.S., carpooling became popular during World War II as a patriotic effort to conserve fuel.</p>
            <p>Modern carpooling apps have revolutionized this culture, making it easier than ever to connect with fellow travelers. The best carpooling communities are built on mutual respect, punctuality, and clear communication about expectations.</p>
            <p>As urban areas become more congested and environmental concerns grow, the culture of carpooling continues to evolve, offering a smart solution to modern transportation challenges.</p>
          </div>
          <button class="read-more-btn" onclick="toggleArticle('article1')">
            <span>Read More</span>
            <i class="fas fa-chevron-down"></i>
          </button>
        </div>
      </div>

      <!-- Article 2: History of Carpooling -->
      <div class="article-card">
        <img src="assets/img/carpool-history.jpg" alt="Carpool History" class="article-image">
        <div class="article-content">
          <h3 class="article-title">History of Carpooling</h3>
          <div class="article-text collapsed" id="article2-text">
            <p>Carpooling has a surprisingly long history, dating back to the early days of the automobile. The concept of ride-sharing emerged almost as soon as cars became common, with neighbors and coworkers organizing shared rides to save money on fuel and maintenance.</p>
            <p>During World War II, carpooling became a national effort in many countries. The U.S. government actively promoted "car-sharing clubs" to conserve rubber and gasoline for the war effort. Posters encouraged citizens to "Share the Ride" as part of their patriotic duty.</p>
            <p>The 1970s oil crises brought another surge in carpooling popularity. As fuel prices skyrocketed, governments implemented policies to encourage ride-sharing, including the creation of high-occupancy vehicle (HOV) lanes that are still used today.</p>
            <p>The digital revolution transformed carpooling in the 21st century. Platforms like GetRider have made it easier to connect drivers and passengers, with features like real-time matching, ratings systems, and mobile payments.</p>
            <p>Today, carpooling is recognized as a key strategy for reducing traffic congestion and carbon emissions in urban areas worldwide. The history of carpooling shows how transportation solutions evolve to meet the challenges of their time.</p>
          </div>
          <button class="read-more-btn" onclick="toggleArticle('article2')">
            <span>Read More</span>
            <i class="fas fa-chevron-down"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="section-title">
      <h2>Community Q&amp;A</h2>
      <p>Posez vos questions et obtenez de l'aide de la communauté GetRider</p>
    </div>

     <!-- Question Form -->
     <div class="card">
      <div class="card-header">
        <h3><i class="fas fa-question-circle"></i> Posez une question</h3>
      </div>
      <div class="card-body">


































      <form method="POST" id="questionForm" onsubmit="return validateQuestionForm()" enctype="multipart/form-data">
     
    
  <!-- Title -->
  <div class="form-group">
    <input type="text" class="form-control" name="question_text" id="question_text" placeholder="Titre de la question">
    <div class="error-text" id="question_text_error">Veuillez saisir un titre pour votre question</div>
    <button type="button" class="btn btn-light ml-2" onclick="startSpeech('question_text')">🎤</button>
  </div>

  <!-- Description -->
  <div class="form-group">
    <textarea class="form-control" name="description" id="question_description" rows="3" placeholder="Détails de la question"></textarea>
    <div class="error-text" id="question_description_error">Veuillez saisir les détails de votre question</div>
    <button type="button" class="btn btn-light ml-2" onclick="startSpeech('question_description')">🎤</button>
  </div>

  <!-- ✅ Image Upload -->
  <div class="form-group mt-4">
    <label for="question_attachment" class="d-block mb-2" style="font-weight: 600;">
      <i class="fas fa-image"></i> Ajouter une image (optionnelle)
    </label>

    <div class="custom-file-upload">
      <input type="file" class="form-control-file" name="attachment" id="question_attachment" accept="image/*" onchange="previewImage(event)">

      <div class="upload-area" onclick="document.getElementById('question_attachment').click();">
        <i class="fas fa-cloud-upload-alt upload-icon"></i>
        <p class="upload-text">Cliquez ou glissez-déposez pour téléverser une image</p>
        <small class="text-muted">Formats acceptés: JPG, PNG, GIF (max 5MB)</small>
      </div>
      <div class="file-preview mt-3 text-center" id="questionAttachmentPreview"></div>
    </div>
  </div>

  <!-- Submit -->
  <input type="hidden" name="add_question" value="1">
  <button type="submit" class="btn btn-primary">
    <i class="fas fa-paper-plane"></i> Poster la question
  </button>
</form>





















































      </div>
    </div>
    <style>
  .custom-file-upload {
    border: 2px dashe drgb(56, 185, 96);
    padding: 20px;
    border-radius: 15px;
    position: relative;
    cursor: pointer;
    background: #f8faff;
    transition: 0.3s ease;
  }

  .custom-file-upload:hover {
    background: #e6f0ff;
    border-color:rgb(56, 185, 96);
  }

  .upload-area {
    text-align: center;
  }

  .upload-icon {
    font-size: 40px;
    color:rgb(0, 255, 42);
  }

  .upload-text {
    margin-top: 10px;
    color: #333;
    font-weight: 500;
  }

  #question_attachment {
    display: none;
  }

  .file-preview img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin-top: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }
</style>
<!--<script>
  function previewImage(event) {
    const preview = document.getElementById('questionAttachmentPreview');
    preview.innerHTML = ''; // Always clear the preview first

    const file = event.target.files[0];

    if (file && file.type.startsWith('image/')) {
      const reader = new FileReader();

      reader.onload = function(e) {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.alt = 'Aperçu de l’image';
        img.classList.add('img-fluid');
        img.style.maxWidth = '100%';
        img.style.borderRadius = '10px';
        preview.appendChild(img);
      };

      reader.readAsDataURL(file);
    }
  }
</script> -->

    <!-- script: speech to text -->
    <script>
      function startSpeech(targetId) {
        const inputField = document.getElementById(targetId);

        if (!('webkitSpeechRecognition' in window)) {
          alert("La reconnaissance vocale n'est pas supportée par votre navigateur.");
          return;
        }

        const recognition = new webkitSpeechRecognition();
        recognition.lang = "fr-FR"; // Utilise la langue française
        recognition.interimResults = false;
        recognition.maxAlternatives = 1;

        recognition.start();

        recognition.onresult = function(event) {
          const transcript = event.results[0][0].transcript;
          if (inputField.tagName === "TEXTAREA") {
            inputField.value += transcript;
          } else {
            inputField.value = transcript;
          }
        };

        recognition.onerror = function(event) {
          console.error("Erreur de reconnaissance vocale:", event.error);
        };
      }

    </script>
       

    <!-- Questions List -->
    <?php if (!empty($questions)): ?>
      <?php foreach ($questions as $question): ?>
        <?php
          $dateQuestion = date("F j, Y \\a\\t g:i a", strtotime($question['created_at']));
          $avatarQuestion = "assets/img/avatar-1.png";
          $userName = "Alex Leepman";
        ?>
        <div class="qna-item card" id="question-<?= $question['id_question'] ?>">
          <div class="card-body">
            <div class="qna-header">
              <img src="<?= $avatarQuestion ?>" alt="Avatar" class="qna-avatar">
              <div class="qna-user">
                <div class="qna-username"><?= htmlspecialchars($userName) ?></div>
                <div class="qna-timestamp"><?= $dateQuestion ?></div>
              </div>
              <div class="qna-actions">
                <button class="btn btn-primary btn-sm" onclick="openEditQuestionModal(<?= $question['id_question'] ?>)">
                  <i class="fas fa-edit"></i> Modifier
                </button>
                <button class="btn btn-danger btn-sm" onclick="openDeleteQuestionModal(<?= $question['id_question'] ?>)">
                  <i class="fas fa-trash"></i> Supprimer
                </button>
              </div>
            </div>
            <div class="qna-content">
              <h3 class="qna-title"><?= nl2br(htmlspecialchars($question['question_text'])) ?></h3>
              <p class="qna-description"><?= nl2br(htmlspecialchars($question['description'])) ?></p>
              
              <?php if (!empty($question['attachments'])): ?>
                <div class="question-image">
                  <?php foreach ($question['attachments'] as $attachment): ?>
                    <img src="<?= htmlspecialchars($attachment['file_path']) ?>" 
                         alt="<?= htmlspecialchars($attachment['file_name']) ?>">
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>

            <!-- Replies -->
            <?php if (!empty($question['replies'])): ?>
              <div class="qna-replies">
                <?php foreach ($question['replies'] as $reply): ?>
                  <?php
                    $dateReply = date("F j, Y \\a\\t g:i a", strtotime($reply['created_at']));
                    $avatarReply = "assets/img/avatar-2.png";
                    $replyUserName = "William Baysen";
                  ?>
                  <div class="qna-item">
                    <div class="qna-header">
                      <img src="<?= $avatarReply ?>" alt="Avatar" class="qna-avatar">
                      <div class="qna-user">
                        <div class="qna-username"><?= htmlspecialchars($replyUserName) ?></div>
                        <div class="qna-timestamp"><?= $dateReply ?></div>
                      </div>
                      <div class="qna-actions">
                        <button class="btn btn-primary btn-sm" onclick="openEditReplyModal(<?= $reply['id_reponse'] ?>, <?= $question['id_question'] ?>)">
                          <i class="fas fa-edit"></i> Modifier
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="openDeleteReplyModal(<?= $reply['id_reponse'] ?>, <?= $question['id_question'] ?>)">
                          <i class="fas fa-trash"></i> Supprimer
                        </button>
                      </div>
                    </div>
                    <div class="qna-content">
                      <p><?= nl2br(htmlspecialchars($reply['reponse_text'])) ?></p>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <!-- Reply Form -->
            <form method="POST" class="reply-form" onsubmit="return validateReplyForm(this)">
              <input type="hidden" name="add_reply" value="1">
              <input type="hidden" name="question_id" value="<?= $question['id_question'] ?>">
              <div class="form-group">
                <?php $response_id = "response_text_" . $question['id_question']; ?>
                <textarea class="form-control" name="response_text" id="<?= $response_id ?>" rows="2" placeholder="Votre réponse..."></textarea>
                <div class="error-text">Veuillez saisir votre réponse</div>
              </div>
              <button type="submit" class="btn btn-secondary">
                <i class="fas fa-reply"></i> Poster la réponse
              </button>
              <button type="button" class="btn btn-light ml-2" onclick="startSpeech('<?= $response_id ?>')">
                🎤
              </button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="empty-state card">
        <i class="fas fa-question-circle"></i>
        <h3>Aucune question pour l'instant</h3>
        <p>Soyez le premier à poser la vôtre !</p>
      </div>
    <?php endif; ?>
  </div>








  <!-- Edit Question Modal -->
  <div class="modal" id="editQuestionModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3><i class="fas fa-edit"></i> Modifier la question</h3>
        <button class="modal-close" onclick="closeModal('editQuestionModal')">&times;</button>
      </div>
      <form method="POST" class="edit-question-form" onsubmit="return validateEditQuestionForm()">
        <div class="modal-body">
          <input type="hidden" name="question_id" id="editQuestionId">
          <div class="form-group">
            <input type="text" class="form-control" name="question_text" id="editQuestionText">
            <div class="error-text" id="editQuestionText_error">Veuillez saisir un titre pour votre question</div>
          </div>
          <div class="form-group">
            <textarea class="form-control" name="description" id="editQuestionDescription" rows="3"></textarea>
            <div class="error-text" id="editQuestionDescription_error">Veuillez saisir les détails de votre question</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('editQuestionModal')">Annuler</button>
          <button type="submit" class="btn btn-primary" name="update_question">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Delete Question Modal -->
  <div class="modal" id="deleteQuestionModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3><i class="fas fa-trash"></i> Supprimer la question</h3>
        <button class="modal-close" onclick="closeModal('deleteQuestionModal')">&times;</button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <p>Voulez-vous vraiment supprimer cette question ? Toutes les réponses associées seront également supprimées.</p>
          <input type="hidden" name="question_id" id="deleteQuestionId">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('deleteQuestionModal')">Annuler</button>
          <button type="submit" class="btn btn-danger" name="delete_question">Supprimer</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit Reply Modal -->
  <div class="modal" id="editReplyModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3><i class="fas fa-edit"></i> Modifier la réponse</h3>
        <button class="modal-close" onclick="closeModal('editReplyModal')">&times;</button>
      </div>
      <form method="POST" class="edit-reply-form" onsubmit="return validateEditReplyForm()">
        <div class="modal-body">
          <input type="hidden" name="reply_id" id="editReplyId">
          <input type="hidden" name="question_id" id="editReplyQuestionId">
          <div class="form-group">
            <textarea class="form-control" name="response_text" id="editReplyText" rows="3"></textarea>
            <div class="error-text" id="editReplyText_error">Veuillez saisir votre réponse</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('editReplyModal')">Annuler</button>
          <button type="submit" class="btn btn-primary" name="update_reply">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Delete Reply Modal -->
  <div class="modal" id="deleteReplyModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3><i class="fas fa-trash"></i> Supprimer la réponse</h3>
        <button class="modal-close" onclick="closeModal('deleteReplyModal')">&times;</button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <p>Confirmez la suppression de cette réponse.</p>
          <input type="hidden" name="reply_id" id="deleteReplyId">
          <input type="hidden" name="question_id" id="deleteReplyQuestionId">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('deleteReplyModal')">Annuler</button>
          <button type="submit" class="btn btn-danger" name="delete_reply">Supprimer</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Hide loader when page is loaded
    window.addEventListener('load', function() {
      document.getElementById('page-preloader').style.display = 'none';
    });

    // Toggle article content
    function toggleArticle(articleId) {
      const textElement = document.getElementById(`${articleId}-text`);
      const button = document.querySelector(`button[onclick="toggleArticle('${articleId}')"]`);
      
      textElement.classList.toggle('collapsed');
      
      if (textElement.classList.contains('collapsed')) {
        button.innerHTML = '<span>Read More</span><i class="fas fa-chevron-down"></i>';
        button.classList.remove('expanded');
      } else {
        button.innerHTML = '<span>Show Less</span><i class="fas fa-chevron-up"></i>';
        button.classList.add('expanded');
      }
    }

    // File upload preview functionality
    document.getElementById('question_attachment').addEventListener('change', function(e) {
      const preview = document.getElementById('questionAttachmentPreview');
      preview.innerHTML = '';
      
      if (this.files && this.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
          const img = document.createElement("img");
          img.src = e.target.result;
          img.style.maxWidth = '100%';
          img.style.height = 'auto';
          preview.appendChild(img);
          
          const removeBtn = document.createElement("button");
          removeBtn.className = "remove-file";
          removeBtn.innerHTML = '<i class="fas fa-times"></i> Supprimer';
          removeBtn.onclick = function(e) {
            e.preventDefault();
            preview.innerHTML = "";
            document.getElementById('question_attachment').value = "";
          };
          preview.appendChild(removeBtn);
        };
        
        reader.readAsDataURL(this.files[0]);
      }
    });

    // Modal functions
    function openEditQuestionModal(id) {
      const question = document.getElementById('question-' + id);
      document.getElementById('editQuestionId').value = id;
      document.getElementById('editQuestionText').value = question.querySelector('.qna-title').textContent.trim();
      document.getElementById('editQuestionDescription').value = question.querySelector('.qna-description').textContent.trim();
      document.getElementById('editQuestionModal').classList.add('active');
      
      // Reset error states
      document.getElementById('editQuestionText').classList.remove('error-field');
      document.getElementById('editQuestionDescription').classList.remove('error-field');
      document.getElementById('editQuestionText_error').style.display = 'none';
      document.getElementById('editQuestionDescription_error').style.display = 'none';
    }

    function openDeleteQuestionModal(id) {
      document.getElementById('deleteQuestionId').value = id;
      document.getElementById('deleteQuestionModal').classList.add('active');
    }

    function openEditReplyModal(id, questionId) {
      const reply = document.querySelector(`.qna-replies .qna-item button[onclick="openEditReplyModal(${id}, ${questionId})"]`).closest('.qna-item').querySelector('p').textContent.trim();
      document.getElementById('editReplyId').value = id;
      document.getElementById('editReplyQuestionId').value = questionId;
      document.getElementById('editReplyText').value = reply;
      document.getElementById('editReplyModal').classList.add('active');
      
      // Reset error state
      document.getElementById('editReplyText').classList.remove('error-field');
      document.getElementById('editReplyText_error').style.display = 'none';
    }

    function openDeleteReplyModal(id, questionId) {
      document.getElementById('deleteReplyId').value = id;
      document.getElementById('deleteReplyQuestionId').value = questionId;
      document.getElementById('deleteReplyModal').classList.add('active');
    }

    function closeModal(id) {
      document.getElementById(id).classList.remove('active');
    }

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
      if (event.target.classList.contains('modal')) {
        event.target.classList.remove('active');
      }
    });

    // Form validation functions
    function validateQuestionForm() {
      let isValid = true;
      const questionText = document.getElementById('question_text');
      const questionDescription = document.getElementById('question_description');
      const fileInput = document.getElementById('question_attachment');
      
      // Reset previous errors
      questionText.classList.remove('error-field');
      questionDescription.classList.remove('error-field');
      document.getElementById('question_text_error').style.display = 'none';
      document.getElementById('question_description_error').style.display = 'none';
      
      // Validate question text
      if (!questionText.value.trim()) {
        questionText.classList.add('error-field');
        document.getElementById('question_text_error').style.display = 'block';
        isValid = false;
      }
      
      // Validate question description
      if (!questionDescription.value.trim()) {
        questionDescription.classList.add('error-field');
        document.getElementById('question_description_error').style.display = 'block';
        isValid = false;
      }
      
      // Optional: Validate file if needed
      if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!validTypes.includes(file.type)) {
          alert('Seules les images JPG, PNG et GIF sont autorisées');
          isValid = false;
        }
        
        if (file.size > maxSize) {
          alert('Fichier trop volumineux. Taille maximale: 5MB');
          isValid = false;
        }
      }
      
      return isValid;
    }
    
    function validateReplyForm(form) {
      const responseText = form.querySelector('textarea[name="response_text"]');
      const errorText = form.querySelector('.error-text');
      
      // Reset previous error
      responseText.classList.remove('error-field');
      errorText.style.display = 'none';
      
      // Validate response text
      if (!responseText.value.trim()) {
        responseText.classList.add('error-field');
        errorText.style.display = 'block';
        return false;
      }
      
      return true;
    }
    
    function validateEditQuestionForm() {
      let isValid = true;
      const questionText = document.getElementById('editQuestionText');
      const questionDescription = document.getElementById('editQuestionDescription');
      
      // Reset previous errors
      questionText.classList.remove('error-field');
      questionDescription.classList.remove('error-field');
      document.getElementById('editQuestionText_error').style.display = 'none';
      document.getElementById('editQuestionDescription_error').style.display = 'none';
      
      // Validate question text
      if (!questionText.value.trim()) {
        questionText.classList.add('error-field');
        document.getElementById('editQuestionText_error').style.display = 'block';
        isValid = false;
      }
      
      // Validate question description
      if (!questionDescription.value.trim()) {
        questionDescription.classList.add('error-field');
        document.getElementById('editQuestionDescription_error').style.display = 'block';
        isValid = false;
      }
      
      return isValid;
    }
    
    function validateEditReplyForm() {
      const responseText = document.getElementById('editReplyText');
      const errorText = document.getElementById('editReplyText_error');
      
      // Reset previous error
      responseText.classList.remove('error-field');
      errorText.style.display = 'none';
      
      // Validate response text
      if (!responseText.value.trim()) {
        responseText.classList.add('error-field');
        errorText.style.display = 'block';
        return false;
      }
      
      return true;
    }

    // Speech to text function
    function startSpeech(targetId) {
      const inputField = document.getElementById(targetId);

      if (!('webkitSpeechRecognition' in window)) {
        alert("La reconnaissance vocale n'est pas supportée par votre navigateur.");
        return;
      }

      const recognition = new webkitSpeechRecognition();
      recognition.lang = "fr-FR";
      recognition.interimResults = false;
      recognition.maxAlternatives = 1;

      recognition.start();

      recognition.onresult = function(event) {
        const transcript = event.results[0][0].transcript;
        if (inputField.tagName === "TEXTAREA") {
          inputField.value += transcript;
        } else {
          inputField.value = transcript;
        }
      };

      recognition.onerror = function(event) {
        console.error("Erreur de reconnaissance vocale:", event.error);
      };
    }

    // Add event listeners for real-time validation
    document.getElementById('question_text').addEventListener('input', function() {
      if (this.value.trim()) {
        this.classList.remove('error-field');
        document.getElementById('question_text_error').style.display = 'none';
      }
    });
    
    document.getElementById('question_description').addEventListener('input', function() {
      if (this.value.trim()) {
        this.classList.remove('error-field');
        document.getElementById('question_description_error').style.display = 'none';
      }
    });
    
    // Add event listeners for all reply forms
    document.querySelectorAll('.reply-form textarea').forEach(textarea => {
      textarea.addEventListener('input', function() {
        if (this.value.trim()) {
          this.classList.remove('error-field');
          this.parentElement.querySelector('.error-text').style.display = 'none';
        }
      });
    });
  </script>
  <footer class="page-footer" style="
    background-color:rgb(0, 0, 0); 
    color: #fff; 
    padding: 50px 0 20px; 
    margin-top: 50px;
    font-family: 'Poppins', sans-serif;
">
  <div class="main-container">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-bottom: 30px;">
      <!-- Column 1: About -->
      <div>
        <h4 style="color: #44d369; margin-bottom: 15px; font-size: 1.1rem;">About GetRider</h4>
        <p style="color: rgba(255,255,255,0.7); line-height: 1.6; font-size: 0.9rem;">
          GetRider connects drivers and passengers for safe, affordable, and eco-friendly carpooling. 
          Join our community to reduce costs and carbon footprints together.
        </p>
      </div>

      <!-- Column 2: Quick Links -->
      <div>
        <h4 style="color: #44d369; margin-bottom: 15px; font-size: 1.1rem;">Quick Links</h4>
        <ul style="list-style: none; padding: 0; line-height: 1.8;">
          <li><a href="mes_trajets.php" style="color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.9rem;">Find a Ride</a></li>
          <li><a href="07_typography.php" style="color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.9rem;">Offer a Ride</a></li>
          <li><a href="03_blog-1.php" style="color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.9rem;">News & Updates</a></li>
          <li><a href="05_blog-post.php" style="color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.9rem;">Help Center</a></li>
        </ul>
      </div>

      <!-- Column 3: Contact -->
      <div>
        <h4 style="color: #44d369; margin-bottom: 15px; font-size: 1.1rem;">Contact Us</h4>
        <ul style="list-style: none; padding: 0; line-height: 1.8;">
          <li style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
            <i class="fas fa-envelope" style="margin-right: 8px;"></i> contact@getrider.com
          </li>
          <li style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
            <i class="fas fa-phone-alt" style="margin-right: 8px;"></i> +216 53 631 750
          </li>
          <li style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
            <i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i> Tunis, Tunisia
          </li>
        </ul>
      </div>

      <!-- Column 4: Social & Newsletter -->
      <div>
        <h4 style="color: #44d369; margin-bottom: 15px; font-size: 1.1rem;">Stay Connected</h4>
        <div style="margin-bottom: 15px;">
          <a href="#" style="color: #fff; margin-right: 10px; font-size: 1.2rem;"><i class="fab fa-facebook-f"></i></a>
          <a href="#" style="color: #fff; margin-right: 10px; font-size: 1.2rem;"><i class="fab fa-twitter"></i></a>
          <a href="#" style="color: #fff; margin-right: 10px; font-size: 1.2rem;"><i class="fab fa-instagram"></i></a>
          <a href="#" style="color: #fff; font-size: 1.2rem;"><i class="fab fa-linkedin-in"></i></a>
        </div>
        <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem; margin-bottom: 10px;">
          Subscribe to our newsletter for updates.
        </p>
        <form style="display: flex;">
          <input type="email" placeholder="Your Email" style="
            padding: 8px 12px;
            border: none;
            border-radius: 4px 0 0 4px;
            flex: 1;
            font-size: 0.9rem;
          ">
          <button type="submit" style="
            background-color: #44d369;
            color: white;
            border: none;
            padding: 0 15px;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
          ">
            <i class="fas fa-paper-plane"></i>
          </button>
        </form>
      </div>
    </div>

  <!-- chatbot front -->
  <!-- Add this right before </body> -->
<!-- Chatbot -->
<div id="chatbot-bubble" onclick="toggleChatbot()">
    <i class="fas fa-comment-dots"></i>
</div>
<div id="chatbot-container">
    <div id="chatbot-header">
        <h3>GetRider Assistant</h3>
        <button onclick="toggleChatbot()">×</button>
  </div>
    <div id="chatbot-messages"></div>
      <div id="chatbot-input">
        <input type="text" id="chatbot-user-input" placeholder="Type your message..." 
               onkeypress="if(event.key === 'Enter') sendMessage()">
        <button onclick="sendMessage()">Send</button>
    </div>
  </div>

  <script>
document.addEventListener('DOMContentLoaded', function () {
    console.log('[Chatbot] Initialized');
    appendMessage('bot', `Hello! I\'m your GetRider assistant. I can help you with: 
- Finding available rides
- Offering rides
- Understanding pricing
- Safety guidelines
- Account management
What would you like to know?`);
});

async function sendMessage() {
    const input = document.getElementById('chatbot-user-input');
    const message = input.value.trim();
    const messagesDiv = document.getElementById('chatbot-messages');

    if (!message) {
        console.warn('[Chatbot] Empty message input.');
        return;
    }

    console.log('[Chatbot] User message:', message);

    appendMessage('user', message);
    input.value = '';

    const typingDiv = document.createElement('div');
    typingDiv.className = 'message bot typing';
    typingDiv.textContent = '...';
    messagesDiv.appendChild(typingDiv);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;

    try {
        console.log('[Chatbot] Sending POST request to API...');
        const response = await fetch('http://localhost/carpooler%20integration/html/dashboard/assets/php/messagerie/Controller/ChatController.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message })
        });

        console.log('[Chatbot] Response received:', response);

        // Remove typing indicator
        messagesDiv.removeChild(typingDiv);

        if (!response.ok) {
            console.error(`[Chatbot] HTTP error! status: ${response.status}`);
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();
        console.log('[Chatbot] Parsed JSON response:', data);

        if (data.error) {
            console.error('[Chatbot] API returned error:', data.error);
            throw new Error(data.error);
        }

        appendMessage('bot', data.reply);

    } catch (error) {
        console.error('[Chatbot] Exception caught:', error);
        appendMessage('bot', '⚠️ Sorry, I encountered an error. Please try again.');
    }

    messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

function appendMessage(who, text) {
    console.log(`[Chatbot] Appending ${who} message:`, text);
    const messagesDiv = document.getElementById('chatbot-messages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${who}`;
    messageDiv.textContent = text;
    messagesDiv.appendChild(messageDiv);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

function toggleChatbot() {
    const container = document.getElementById('chatbot-container');
    if (container.style.display === 'none' || container.style.display === '') {
        container.style.display = 'flex';
        document.getElementById('chatbot-user-input').focus();
        console.log('[Chatbot] Opened');
    } else {
        container.style.display = 'none';
        console.log('[Chatbot] Closed');
    }
}

// Add Enter key listener with debugging
document.getElementById('chatbot-user-input').addEventListener('keypress', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        console.log('[Chatbot] Enter key pressed');
        sendMessage();
    }
});
</script>

<style>
 /* Chatbot styles */
#chatbot-bubble {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 65px;
    height: 65px;
    background-color: var(--primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(68, 211, 105, 0.3);
    z-index: 1000;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

#chatbot-bubble:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(68, 211, 105, 0.4);
}

#chatbot-bubble i {
    font-size: 24px;
    color: white;
}

#chatbot-container {
    display: none;
    position: fixed;
    bottom: 100px;
    right: 20px;
    width: 380px;
    height: 550px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    flex-direction: column;
    z-index: 1000;
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

#chatbot-header {
    padding: 20px;
    background: var(--primary);
    color: white;
    border-radius: 20px 20px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

#chatbot-header h3 {
    font-size: 1.2rem;
    font-weight: 600;
}

#chatbot-header button {
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    padding: 0 5px;
    transition: transform 0.2s ease;
}

#chatbot-header button:hover {
    transform: scale(1.2);
}

#chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    background: #f8f9fa;
}

#chatbot-messages::-webkit-scrollbar {
    width: 6px;
}

#chatbot-messages::-webkit-scrollbar-thumb {
    background: #ddd;
    border-radius: 3px;
}

#chatbot-input {
    padding: 20px;
    border-top: 1px solid #eee;
    display: flex;
    gap: 12px;
    background: white;
    border-radius: 0 0 20px 20px;
}

#chatbot-input input {
    flex: 1;
    padding: 12px 20px;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    outline: none;
    font-size: 0.95rem;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

#chatbot-input input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(68, 211, 105, 0.1);
}

#chatbot-input button {
    background: var(--primary);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
    transition: transform 0.2s ease, background-color 0.2s ease;
}

#chatbot-input button:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

.message {
    margin-bottom: 16px;
    padding: 12px 18px;
    border-radius: 18px;
    max-width: 85%;
    font-size: 0.95rem;
    line-height: 1.4;
    position: relative;
    animation: messageIn 0.3s ease-out;
}

@keyframes messageIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.message.user {
    background: var(--primary);
    color: white;
    margin-left: auto;
    border-bottom-right-radius: 5px;
    box-shadow: 0 2px 10px rgba(68, 211, 105, 0.2);
}

.message.bot {
    background: white;
    color: var(--dark);
    margin-right: auto;
    border-bottom-left-radius: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.message.typing {
    background: #e9ecef;
    color: #666;
    margin-right: auto;
    padding: 8px 16px;
    border-radius: 15px;
    font-size: 0.9rem;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { opacity: 0.5; }
    50% { opacity: 1; }
    100% { opacity: 0.5; }
}
</style>


    <!-- Copyright -->
    <div style="
      border-top: 1px solid rgba(255,255,255,0.1);
      padding-top: 20px;
      text-align: center;
      color: rgba(113, 200, 145, 0.69);
      font-size: 0.8rem;
    ">
      <p>&copy; 2025 GetRider. All rights reserved. | <a href="#" style="color: rgba(255,255,255,0.7); text-decoration: none;">Privacy Policy</a> | <a href="#" style="color: rgba(255,255,255,0.7); text-decoration: none;">Terms of Service</a></p>
    </div>
  </div>
</footer>
<script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/uikit.min.js"></script>
  <script src="assets/js/uikit-icons.min.js"></script>
  <script src="assets/js/datepicker.min.js"></script>
  <script src="assets/js/i18n/datepicker.en.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
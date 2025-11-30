<?php
include_once 'dashboard/assets/php/reclamation/config.php';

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



/// Handle chatbot requests
if (isset($_POST['prompt'])) {
    // Affichage des erreurs en dev
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Toujours renvoyer du JSON
    header("Content-Type: application/json");

    // Clé Gemini (stocke-la dans un fichier .env en prod !)
    $API_KEY = "AIzaSyCTByoqOCeHIv--Bv1P4FsgZ1ctM3T78i4";
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $API_KEY;

    // Lire et décoder le prompt envoyé depuis JS
    $prompt = $_POST['prompt'] ?? "";

    if (!$prompt) {
        echo json_encode(["reply" => "Prompt vide ou invalide"]);
        exit;
    }

    // Corps de la requête vers l'API Gemini
    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ]
    ];

    // Préparation du contexte HTTP
    $options = [
        "http" => [
            "method" => "POST",
            "header" => "Content-Type: application/json",
            "content" => json_encode($data)
        ]
    ];

    $context = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);

    // Si appel échoue
    if ($response === false) {
        echo json_encode(["reply" => "Erreur lors de l'appel à Gemini"]);
        exit;
    }

    // Décodage de la réponse JSON
    $result = json_decode($response, true);

    // Vérifie si la réponse est bien structurée
    if (isset($result["candidates"][0]["content"]["parts"][0]["text"])) {
        $reply = $result["candidates"][0]["content"]["parts"][0]["text"];
        echo json_encode(["reply" => $reply]);
    } else {
        echo json_encode([
            "reply" => "Réponse inattendue de l'API.",
            "debug" => $result // utile pour débug
        ]);
    }
    exit;
}

// Handle reclamation database query
try {
    $db = config::getConnexion();
    $sql = "SELECT r.id_reclamation, r.type_reclamation, r.description, r.date_reclamation,
            s.statut, s.commentaire, s.date_mise_a_jour
            FROM reclamation r
            LEFT JOIN statut_reclamation s ON r.id_reclamation = s.id_reclamation
            ORDER BY r.date_reclamation DESC";

    $stmt = $db->query($sql);
    $reclamations = $stmt->fetchAll();
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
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
    <meta charset="utf-8" />
    <title>06_contacts</title>
    <meta content="Chernyh Mihail" name="author" />
    <meta content="GetRider" name="description" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="HandheldFriendly" content="true" />
    <meta name="format-detection" content="telephone=no" />
    <meta content="IE=edge" http-equiv="X-UA-Compatible" />
    <link rel="stylesheet" href="assets/css/uikit.min.css" />
    <link rel="stylesheet" href="assets/css/all.min.css" />
    <link rel="stylesheet" href="assets/css/datepicker.min.css" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <style>
    :root {
          --primary: #44d369;
          --primary-dark: #38b960;
          --secondary:rgb(27, 27, 27);
          --light: #f8f9fa;
          --dark: #212529;
          --gray: #6c757d;
          --light-gray: #e9ecef;
          --border-radius: 12px;
          --box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
          --transition: all 0.3s ease;
        }
  .page-footer {
            background-color: var(--secondary); 
            color: #fff; 
            padding: 50px 0 20px; 
            margin-top: 50px;
            font-family: 'Poppins', sans-serif;
        }
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .footer-grid {
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 30px; 
            margin-bottom: 30px;
        }
        .footer-column h4 {
            color: var(--primary); 
            margin-bottom: 15px; 
            font-size: 1.1rem;
        }
        .footer-column p {
            color: rgba(255,255,255,0.7); 
            line-height: 1.6; 
            font-size: 0.9rem;
        }
        .footer-column ul {
            list-style: none; 
            padding: 0; 
            line-height: 1.8;
        }
        .footer-column li {
            margin-bottom: 8px;
        }
        .footer-column a {
            color: rgba(255,255,255,0.7); 
            text-decoration: none; 
            font-size: 0.9rem;
            transition: var(--transition);
        }
        .footer-column a:hover {
            color: var(--primary);
        }
        .footer-social {
            margin-bottom: 15px;
        }
        .footer-social a {
            color: #fff; 
            margin-right: 10px; 
            font-size: 1.2rem;
            transition: var(--transition);
        }
        .footer-social a:hover {
            color: var(--primary);
        }
        .footer-newsletter input[type="email"] {
            padding: 8px 12px;
            border: none;
            border-radius: 4px 0 0 4px;
            flex: 1;
            font-size: 0.9rem;
        }
        .footer-newsletter button {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0 15px;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
            transition: var(--transition);
        }
        .footer-newsletter button:hover {
            background-color: var(--primary-dark);
        }
        .footer-copyright {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            text-align: center;
            color: rgba(255,255,255,0.5);
            font-size: 0.8rem;
        }
        .footer-copyright a {
            color: rgba(255,255,255,0.7); 
            text-decoration: none;
            transition: var(--transition);
        }
        .footer-copyright a:hover {
            color: var(--primary);
        }
      
    .error-message {
        color: red;
        font-size: 0.9em;
        margin-top: 5px;
    }
    .uk-alert {
        margin-bottom: 20px;
    }
    .uk-card-hover {
        transition: all 0.3s ease;
        margin-bottom: 20px;
        border-left: 4px solid #4CAF50;
    }
    .uk-card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    /* Chatbot Popup Styling */
    .chat-container {
        display: none;
        position: fixed;
        bottom: 80px; /* Aligné à droite, comme la capture */
        right: 20px;  /* Aligné à droite */
        width: 360px; /* Même largeur que la capture */
        max-height: 80vh; /* Hauteur maximale comme la capture */
        background-color: #fff;
        border-radius: 18px; /* Coins arrondis comme la capture */
        overflow: hidden;
        flex-direction: column;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Ombre légère */
        z-index: 1000;
    }
    .chat-header {
        background-color: #4CAF50; /* Votre couleur verte */
        color: white;
        padding: 16px;
        font-size: 18px;
        text-align: center;
        position: relative;
    }
    .close-button {
        position: absolute;
        right: 15px;
        top: 15px;
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
    }
    #chatbot-messages {
        padding: 16px;
        height: 360px; /* Hauteur fixe pour les messages */
        overflow-y: auto;
        background: #fff;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .message {
        padding: 10px 16px;
        border-radius: 18px;
        max-width: 75%;
        font-size: 14px;
        line-height: 1.4;
        word-wrap: break-word;
    }
    .user-message {
        align-self: flex-end;
        background-color: #4CAF50; /* Votre couleur verte */
        color: white;
    }
    .bot-message {
        align-self: flex-start;
        background-color: #e5e5e5; /* Votre couleur grise */
        color: black;
    }
    #chat-controls {
        display: flex;
        gap: 10px;
        padding: 12px;
        border-top: 1px solid #ddd;
        background-color: #fff;
    }
    #user-input {
        flex: 1;
        padding: 10px 16px;
        border-radius: 20px;
        border: 1px solid #ccc;
        font-size: 14px;
        outline: none;
    }
    #send-button {
        background-color: #4CAF50; /* Votre couleur verte */
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 20px;
        cursor: pointer;
        font-weight: bold;
        font-size: 14px;
    }
    /* Chatbot Toggle Button */
    .chatbot-toggle {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #4CAF50; /* Votre couleur verte */
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        z-index: 1000;
        transition: transform 0.2s;
    }
    .chatbot-toggle:hover {
        transform: scale(1.1);
    }
    .chatbot-emoji {
        font-size: 2em;
        animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.2);
        }
        100% {
            transform: scale(1);
        }
    }

    .custom-dropdown {
      background: #ffffff;
      color: #000000;
      border: 1px solid #dcdcdc;
      border-radius: 8px;
      min-width: 160px;
      padding: 10px 0;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .custom-dropdown a {
      color: #000 !important;
      font-weight: 500;
      padding: 10px 20px;
      display: block;
      transition: all 0.2s ease;
    }

    .custom-dropdown a.logout-link:hover {
      color: red !important;
      background-color: #fef2f2;
    }
    .page-header__user .uk-button-default {
      background: #fff;
      color: #000;
      border: 1px solid #ccc;
      font-weight: 500;
      border-radius: 6px;
    }
</style>
</head>
<body class="page-contacts">
    
    <div class="page-wrapper">
        
    

    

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






        <main class="page-main">
            <div class="section-banner">
                <div class="section-banner__bg">
                    <div class="uk-cover-container">
                        <img src="assets/img/img-banner-contacts.jpg" alt="img-banner" data-uk-cover /><canvas></canvas>
                    </div>
                </div>
                <div class="section-banner__content">
                    <div class="uk-overlay uk-position-center-left uk-width-1-1">
                        <div class="uk-container uk-width-1-1">
                            <div class="section-banner__title">
                                <h1>Contact Us</h1>
                            </div>
                            <div class="section-banner__text decor-bottom">
                                We simplify student life with smart, eco-friendly carpooling.
                                Our platform connects university drivers and passengers,
                                making travel cheaper, greener, and easier — all tailored for
                                campus life.<br />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contacts-info">
                <div class="uk-section uk-container">
                    <div class="uk-grid uk-grid-collapse" data-uk-grid>
                        <div class="uk-width-3-5@m">
                            <div class="contacts-info-img">
                                <img src="assets/img/img-contacts.jpg" alt="img-contacts" />
                            </div>
                        </div>
                        <div class="uk-width-2-5@m">
                            <div class="contacts-info-box">
                                <h3 class="contacts-info-box__title">
                                    Have a question or<br />
                                    Need more information?
                                </h3>
                                <p class="contacts-info-box__text">
                                    Give us a call or send us an email for assistance.
                                </p>
                                <ul class="contacts-info-box__list">
                                    <li>
                                        <a href="tel:17002310025"><img src="assets/img/ico-phone.png" alt="icon" /><span>+216 29052284</span></a>
                                    </li>
                                    <li>
                                        <a href="mailto:Hopfulhorizon@esprit.com"><img src="assets/img/ico-email.png" alt="icon" /><span>Hopfulhorizon@esprit.com</span></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="uk-grid uk-child-width-1-3@m uk-margin-large-top" data-uk-grid>
                        <div>
                            <div class="contacts-info-item">
                                <div class="contacts-info-item__title">Corporate Office</div>
                                <div class="contacts-info-item__content">
                                    <p>
                                        Esprit, Ariana<br />
                                        Tunis<br />
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="contacts-info-item">
                                <div class="contacts-info-item__title">Get In Touch</div>
                                <div class="contacts-info-item__content">
                                    <ul class="uk-list uk-list-collapse">
                                        <li><a class="phone-numb" href="tel:21629052284">+216 29052284 </a></li>
                                        <li><a href="mailto:FastRide@contact.com">Contact@fast.com</a></li>
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="contacts-info-item">
                                <div class="contacts-info-item__title">Customer Support</div>
                                <div class="contacts-info-item__content">
                                    <ul class="uk-list uk-list-collapse">
                                        <li><b>Mon to Sat:</b> 09:00am - 08:00pm</li>
                                        <li><b>Sunday:</b> 10:00am - 06:00pm</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contacts-info-map-and-form">
                <div class="uk-grid uk-child-width-1-2@m uk-grid-collapse" data-uk-grid>
                    <div>
                        <div class="contacts-info-form">
                            <div class="contacts-info-form__title">
                                Envoyer une Réclamation
                            </div>
                            <?php if (isset($_GET['success'])): ?>
                                <div class="uk-alert-success" uk-alert>
                                    <a class="uk-alert-close" uk-close></a>
                                    <p>✅ Réclamation envoyée avec succès !</p>
                                </div>
                            <?php endif; ?>
                            <?php if (isset($_GET['error'])): ?>
                                <div class="uk-alert-danger" uk-alert>
                                    <a class="uk-alert-close" uk-close></a>
                                    <p>
                                        ❌
                                        <?php
                                        switch ($_GET['error']) {
                                            case 'missing_fields':
                                                echo "Tous les champs sont obligatoires";
                                                break;
                                            case 'database_error':
                                                echo "Erreur serveur : " . (isset($_GET['message']) ? htmlspecialchars($_GET['message']) : "Veuillez réessayer");
                                                break;
                                            case 'short_description':
                                                echo "La description doit contenir au moins 10 caractères";
                                                break;
                                            case 'invalid_type':
                                                echo "Type de réclamation invalide";
                                                break;
                                            case 'invalid_method':
                                                echo "Méthode de soumission invalide";
                                                break;
                                            case 'insertion_failed':
                                                echo "Échec de l'insertion dans la base de données";
                                                break;
                                        }
                                        ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                            <form action="ajouterReclamation.php" method="POST" id="form-reclamation">
                                <div class="uk-grid uk-grid-small" data-uk-grid>
                                    <div class="uk-width-1-1">
                                        <label class="uk-form-label" for="type_reclamation">Type de Réclamation :</label>
                                        <select class="uk-select" name="type_reclamation" id="type_reclamation">
                                            <option value="">-- Sélectionner --</option>
                                            <option value="conduite">Conduite</option>
                                            <option value="paiement">Paiement</option>
                                            <option value="comportement">Comportement</option>
                                            <option value="autre">Autre</option>
                                        </select>
                                        <div id="error-type" class="error-message"></div>
                                    </div>
                                    <div class="uk-width-1-1">
                                        <label class="uk-form-label" for="description">Description :</label>
                                        <textarea class="uk-textarea" name="description" id="description" rows="5"></textarea>
                                        <div id="error-description" class="error-message"></div>
                                    </div>
                                    <div class="uk-width-1-1">
                                        <button class="uk-button uk-button-danger uk-button-large" type="submit">Envoyer</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="uk-flex-first@m">
                        <div class="contacts-info-map">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3190.755451600704!2d10.186372315295154!3d36.89946697993218!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12e2cb7454c6ed51%3A0x683b3ab5565cdd72!2sESPRIT%20-%20%C3%89cole%20Sup%C3%A9rieure%20Priv%C3%A9e%20d%27Ing%C3%A9nierie%20et%20de%20Technologies!5e0!3m2!1sfr!2stn!4v1714312345678!5m2!1sfr!2stn"
                                loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-section uk-container">
                <div class="uk-card uk-card-default uk-card-body">
                    <h2 class="uk-card-title">Historique de Mes Réclamations</h2>
                    <?php if (count($reclamations) > 0): ?>
                        <div class="uk-grid-small uk-child-width-1-1" uk-grid>
                            <?php foreach ($reclamations as $rec): ?>
                                <div class="uk-card uk-card-default uk-card-body uk-card-hover">
                                    <h3 class="uk-card-title">
                                        <?= htmlspecialchars($rec['type_reclamation']) ?>
                                    </h3>
                                    <p><strong>Description :</strong>
                                        <?= nl2br(htmlspecialchars($rec['description'])) ?>
                                    </p>
                                    <p><strong>Date :</strong>
                                        <?= htmlspecialchars($rec['date_reclamation']) ?>
                                    </p>
                                    <p><strong>Statut :</strong>
                                        <? htmlspecialchars($rec['statut']) ?>
                                    </p>
                                    <?php if (!empty($rec['commentaire']) && $rec['statut'] !== 'Non traité'): ?>
                                        <div class="uk-alert-primary" uk-alert>
                                            <h4>Réponse de l'administration</h4>
                                            <p>
                                                <?= nl2br(htmlspecialchars($rec['commentaire'])) ?>
                                            </p>
                                            <?php if (!empty($rec['date_mise_a_jour'])): ?>
                                                <small>Répondu le
                                                    <?= htmlspecialchars($rec['date_mise_a_jour']) ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="uk-alert-warning" uk-alert>
                                            <p>En attente de réponse de l'administration...</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="uk-alert" uk-alert>
                            <p>Vous n'avez pas encore soumis de réclamations.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="chat-container" id="chatbot-popup">
                <div class="chat-header">
                    Assistant Covoiturage
                    <button class="close-button" id="close-button">×</button>
                </div>
                <div id="chatbot-messages"></div>
                <div id="chat-controls">
                    <input
                        type="text"
                        id="user-input"
                        placeholder="Ex: Trouver un trajet Paris-Lyon..."
                        class="uk-input"
                    />
                    <button id="send-button" class="uk-button uk-button-primary">Envoyer</button>
                </div>
            </div>
            <div class="chatbot-toggle" id="chatbot-toggle">
                <span class="chatbot-emoji">🌐</span>
            </div>
        </main>
       <footer class="page-footer">
    <div class="footer-container">
            <div class="footer-grid">
                <!-- Column 1: About -->
                <div class="footer-column">
                    <h4>About GetRider</h4>
                    <p>
                        GetRider connects drivers and passengers for safe, affordable, and eco-friendly carpooling. 
                        Join our community to reduce costs and carbon footprints together.
                    </p>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="footer-column">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="mes_trajet.php">Find a Ride</a></li>
                        <li><a href="07_typography.php">Offer a Ride</a></li>
                        <li><a href="03_blog-1.php">News & Updates</a></li>
                        <li><a href="05_blog-post.php">Help Center</a></li>
                    </ul>
                </div>

                <!-- Column 3: Contact -->
                <div class="footer-column">
                    <h4>Contact Us</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> Contact@getrider.com</li>
                        <li><i class="fas fa-phone-alt"></i> +216 29 052 284</li>
                        <li><i class="fas fa-map-marker-alt"></i> Tunis, Tunisia</li>
                    </ul>
                </div>

                <!-- Column 4: Social & Newsletter -->
                <div class="footer-column">
                    <h4>Stay Connected</h4>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                    <p>Subscribe to our newsletter for updates.</p>
                    <form class="footer-newsletter" style="display: flex;">
                        <input type="email" placeholder="Your Email">
                        <button type="submit"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>

            <!-- Copyright -->
            <div class="footer-copyright">
                <p>&copy; 2025 GetRider. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    </div>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/uikit.min.js"></script>
    <script src="assets/js/uikit-icons.min.js"></script>
    <script src="assets/js/datepicker.min.js"></script>
    <script src="assets/js/i18n/datepicker.en.js"></script>



    <script>
    document.addEventListener("DOMContentLoaded", function () {
        // Form Validation
        const form = document.getElementById("form-reclamation");
        const type = document.getElementById("type_reclamation");
        const desc = document.getElementById("description");
        const errorType = document.getElementById("error-type");
        const errorDesc = document.getElementById("error-description");

        function validateType() {
            if (type.value.trim() === "") {
                errorType.textContent = "Veuillez sélectionner un type de réclamation.";
                return false;
            } else {
                errorType.textContent = "";
                return true;
            }
        }

        function validateDesc() {
            const value = desc.value.trim();
            if (value === "") {
                errorDesc.textContent = "Veuillez entrer une description.";
                return false;
            } else if (value.length < 10) {
                errorDesc.textContent = "La description doit contenir au moins 10 caractères.";
                return false;
            } else {
                errorDesc.textContent = "";
                return true;
            }
        }

        type.addEventListener("change", validateType);
        desc.addEventListener("input", validateDesc);

        form.addEventListener("submit", function (event) {
            const validType = validateType();
            const validDesc = validateDesc();
            if (!validType || !validDesc) {
                event.preventDefault();
            }
        });

        // Faire disparaître les messages après 5 secondes
        const alerts = document.querySelectorAll('.uk-alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        });

        // Chatbot Functionality
        const chatbotPopup = document.getElementById("chatbot-popup");
        const chatbotToggle = document.getElementById("chatbot-toggle");
        const closeButton = document.getElementById("close-button");
        const messagesContainer = document.getElementById("chatbot-messages");
        const userInput = document.getElementById("user-input");
        const sendButton = document.getElementById("send-button");

        function openChatbot() {
            chatbotPopup.style.display = "flex";
            chatbotToggle.style.display = "none"; // Disparaît l'emoji
            if (messagesContainer.children.length === 0) {
                addMessage(
                    "Bonjour ! Je suis l'assistant de covoiturage étudiant. Comment puis-je vous aider ?",
                    false
                );
            }
        }

        function closeChatbot() {
            chatbotPopup.style.display = "none";
            chatbotToggle.style.display = "flex"; // Réapparaît l'emoji
        }

        function addMessage(text, isUser) {
            const messageDiv = document.createElement("div");
            messageDiv.classList.add(
                "message",
                isUser ? "user-message" : "bot-message"
            );
            messageDiv.textContent = text;
            messagesContainer.appendChild(messageDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        async function handleSend() {
            const userMessage = userInput.value.trim();
            if (!userMessage) return;

            addMessage(userMessage, true);
            userInput.value = "";
            userInput.disabled = true;
            sendButton.disabled = true;

            const typing = document.createElement("div");
            typing.textContent = "Je recherche...";
            typing.classList.add("bot-message", "message");
            messagesContainer.appendChild(typing);

            try {
                const response = await fetch("06_contact.php?chatbot=1", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: "prompt=" + encodeURIComponent(userMessage)
                });

                if (!response.ok) {
                    throw new Error(`Erreur HTTP: ${response.status} ${response.statusText}`);
                }

                const data = await response.json();
                messagesContainer.removeChild(typing);
                if (data.reply) {
                    addMessage(data.reply, false);
                } else {
                    addMessage("Erreur: Réponse vide ou invalide", false);
                    console.error("Réponse invalide:", data);
                }
            } catch (error) {
                messagesContainer.removeChild(typing);
                addMessage(`Erreur de connexion au serveur: ${error.message}`, false);
                console.error("Erreur lors de l'appel au chatbot:", error);
            } finally {
                userInput.disabled = false;
                sendButton.disabled = false;
                userInput.focus();
            }
        }

        chatbotToggle.addEventListener("click", openChatbot);
        closeButton.addEventListener("click", closeChatbot);
        sendButton.addEventListener("click", handleSend);
        userInput.addEventListener("keypress", (e) => {
            if (e.key === "Enter") handleSend();
        });
    });
 </script>
 <!--<script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/uikit.min.js"></script>
  <script src="assets/js/uikit-icons.min.js"></script>
  <script src="assets/js/datepicker.min.js"></script>
  <script src="assets/js/i18n/datepicker.en.js"></script>
  <script src="assets/js/main.js"></script>-->
</body>
</html>
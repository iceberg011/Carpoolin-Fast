<?php

include_once 'config.php';
include_once 'dashboard/assets/php/trajet/Controller/CommandeC.php';
include_once 'dashboard/assets/php/trajet/Model/Commande.php';


$commandeC = new CommandeC();
$commandes = $commandeC->listCommandes();

// Handle deletion
if (isset($_GET['delete_id'])) {
    $result = $commandeC->deleteCommande($_GET['delete_id']);
    if ($result['success']) {
        $message = "Réservation supprimée avec succès";
        // Refresh the list
        $commandes = $commandeC->listCommandes();
    } else {
        $message = $result['message'] ?? "Erreur lors de la suppression";
    }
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Réservations</title>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin=""/>
    <!-- Leaflet Routing Machine CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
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

  .modal-footer {
      padding: 20px;
      border-top: 1px solid var(--light-gray);
      display: flex;
      justify-content: flex-end;
      gap: 10px;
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

        /* Main Content Styles */
        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            font-size: 36px;
            font-weight: 500;
            margin-bottom: 30px;
            color: var(--secondary);
        }

        .actions {
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
            border: none;
            font-size: 1rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
            border: 2px solid var(--primary);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(68, 211, 105, 0.3);
        }

        /* Reservation Cards */
        .reservations-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .reservation-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 20px;
            transition: var(--transition);
        }

        .reservation-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        }

        .reservation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--light-gray);
        }

        .reservation-id {
            font-weight: 600;
            color: var(--secondary);
            font-size: 1.1rem;
        }

        .reservation-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            text-transform: capitalize;
        }

        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-paid { background-color: #d4edda; color: #155724; }
        .status-refunded { background-color: #d1ecf1; color: #0c5460; }
        .status-failed { background-color: #f8d7da; color: #721c24; }

        .reservation-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .reservation-details div {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .reservation-details strong {
            color: var(--secondary);
            font-weight: 600;
        }

        .reservation-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-edit {
            background-color: var(--secondary);
            color: white;
        }

        .btn-edit:hover {
            background-color: #1a252f;
            transform: translateY(-2px);
        }

        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }

        .btn-add {
            display: inline-block;
            margin-bottom: 30px;
            padding: 12px 24px;
            background-color: var(--primary);
            color: white;
            font-weight: 500;
        }

        .btn-add:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .message {
            padding: 15px;
            margin-bottom: 25px;
            border-radius: var(--border-radius);
            font-weight: 500;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid var(--primary);
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #e74c3c;
        }

        /* Footer */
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

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 20px;
            border-radius: var(--border-radius);
            width: 80%;
            max-width: 900px;
            max-height: 80vh;
            overflow: auto;
            position: relative;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            position: absolute;
            right: 20px;
            top: 10px;
        }

        .close:hover {
            color: black;
        }

        #mapModal {
            height: 500px;
            width: 100%;
            margin-top: 15px;
            border-radius: 8px;
        }

        .route-info {
            margin: 15px 0;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }

        @media (max-width: 767px) {
            .page-header {
                padding: 15px;
            }
            .page-header__nav {
                display: none;
            }
            
            .container {
                padding: 15px;
            }
            
            h1 {
                font-size: 28px;
            }
            
            .reservation-details {
                grid-template-columns: 1fr;
            }
            
            .modal-content {
                width: 95%;
                margin: 10% auto;
            }
            
            #mapModal {
                height: 300px;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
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

    <div class="container">
        <h1>Gestion des Réservations</h1>
        
        <?php if (isset($message)): ?>
            <div class="message <?= strpos($message, 'succès') !== false ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>
        
        <a href="addReservationfront.php" class="btn btn-add">Nouvelle Réservation</a>
        
        <div class="reservations-list">
            <?php if (empty($commandes)): ?>
                <div class="reservation-card">
                    <p>Aucune réservation trouvée</p>
                </div>
            <?php else: ?>
                <?php foreach ($commandes as $commande): ?>
                    <div class="reservation-card">
                        <div class="reservation-header">
                            <span class="reservation-id">Réservation #<?= htmlspecialchars($commande['id_commande']) ?></span>
                            <span class="reservation-status 
                                status-<?= str_replace(' ', '-', htmlspecialchars($commande['statut_paiement'])) ?>">
                                <?= htmlspecialchars(ucfirst($commande['statut_paiement'])) ?>
                            </span>
                        </div>
                        
                        <div class="reservation-details">
                            <div>
                                <strong>Client:</strong> <?= htmlspecialchars($commande['client_prenom'] . ' ' . $commande['client_nom']) ?><br>
                                <strong>Trajet:</strong> <?= htmlspecialchars($commande['lieu_depart'] . ' → ' . $commande['lieu_arrivee']) ?><br>
                                <strong>Places réservées:</strong> <?= htmlspecialchars($commande['nb_places_reservees']) ?>
                            </div>
                            <div>
                                <strong>Date réservation:</strong> <?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?><br>
                                <strong>Montant total:</strong> <?= htmlspecialchars(number_format($commande['montant_total'], 2)) ?> €
                            </div>
                        </div>
                        
                        <div class="reservation-actions">
                            <a href="editReservation.php?id=<?= $commande['id_commande'] ?>" class="btn btn-edit">Modifier</a>
                            <a href="reservation.php?delete_id=<?= $commande['id_commande'] ?>" class="btn btn-delete" 
                               onclick="return confirm('Confirmer la suppression de cette réservation?')">Supprimer</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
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

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>
    <!-- Leaflet Routing Machine JS -->
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    
    <script>
        // Variables globales pour la carte et le contrôle d'itinéraire
        let map;
        let routingControl;
        
        // Fonction pour afficher la modal avec l'itinéraire
        function showRouteModal(depart, arrivee) {
            const modal = document.getElementById("routeModal");
            const routeTitle = document.getElementById("routeTitle");
            
            // Mettre à jour le titre de la modal
            routeTitle.textContent = `Itinéraire: ${depart} → ${arrivee}`;
            
            // Afficher la modal
            modal.style.display = "block";
            
            // Initialiser la carte si ce n'est pas déjà fait
            if (!map) {
                initMap(depart, arrivee);
            } else {
                updateRoute(depart, arrivee);
            }
        }
        
        // Fermer la modal
        document.querySelector('.close').onclick = function() {
            document.getElementById("routeModal").style.display = "none";
        }
        
        // Fermer la modal en cliquant à l'extérieur
        window.onclick = function(event) {
            if (event.target == document.getElementById("routeModal")) {
                document.getElementById("routeModal").style.display = "none";
            }
        }
        
        // Initialiser la carte
        function initMap(depart, arrivee) {
            // Créer la carte dans la modal
            map = L.map('mapModal').setView([33.8869, 9.5375], 6); // Centré sur la Tunisie
            
            // Ajouter la couche OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Initialiser le contrôle d'itinéraire
            routingControl = L.Routing.control({
                waypoints: [],
                routeWhileDragging: true,
                showAlternatives: false,
                fitSelectedRoutes: true,
                lineOptions: {
                    styles: [{ color: '#2196F3', opacity: 0.7, weight: 5 }]
                },
                addWaypoints: false,
                draggableWaypoints: false,
                router: L.Routing.osrmv1({
                    serviceUrl: 'https://router.project-osrm.org/route/v1'
                })
            }).addTo(map);
            
            // Mettre à jour l'itinéraire avec les lieux sélectionnés
            updateRoute(depart, arrivee);
        }
        
        // Mettre à jour l'itinéraire
        function updateRoute(depart, arrivee) {
            // Utiliser l'API Nominatim pour géocoder les adresses
            Promise.all([
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(depart)}&accept-language=fr`)
                    .then(response => response.json()),
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(arrivee)}&accept-language=fr`)
                    .then(response => response.json())
            ]).then(results => {
                const start = results[0][0];
                const end = results[1][0];
                
                if (start && end) {
                    const startLatLng = L.latLng(start.lat, start.lon);
                    const endLatLng = L.latLng(end.lat, end.lon);
                    
                    // Mettre à jour les points de passage
                    routingControl.setWaypoints([startLatLng, endLatLng]);
                    
                    // Ajuster la vue pour afficher l'ensemble de l'itinéraire
                    map.fitBounds(L.latLngBounds(startLatLng, endLatLng), { padding: [50, 50] });
                    
                    // Ajouter des marqueurs
                    L.marker(startLatLng).addTo(map)
                        .bindPopup(`<b>Départ:</b> ${depart}`)
                        .openPopup();
                    
                    L.marker(endLatLng).addTo(map)
                        .bindPopup(`<b>Arrivée:</b> ${arrivee}`);
                    
                    // Mettre à jour les informations d'itinéraire
                    document.getElementById("routeInfo").innerHTML = `
                        <p><strong>Départ:</strong> ${depart}</p>
                        <p><strong>Arrivée:</strong> ${arrivee}</p>
                    `;
                } else {
                    document.getElementById("routeInfo").innerHTML = `
                        <p>Impossible de trouver les coordonnées pour un ou plusieurs lieux.</p>
                        <p><strong>Départ:</strong> ${depart}</p>
                        <p><strong>Arrivée:</strong> ${arrivee}</p>
                    `;
                }
            }).catch(error => {
                console.error("Erreur lors de la récupération des coordonnées:", error);
                document.getElementById("routeInfo").innerHTML = `
                    <p>Une erreur s'est produite lors de la récupération de l'itinéraire.</p>
                    <p><strong>Départ:</strong> ${depart}</p>
                    <p><strong>Arrivée:</strong> ${arrivee}</p>
                `;
            });
        }
    </script>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/uikit.min.js"></script>
    <script src="assets/js/uikit-icons.min.js"></script>
    <script src="assets/js/datepicker.min.js"></script>
    <script src="assets/js/i18n/datepicker.en.js"></script>
</body>
</html>
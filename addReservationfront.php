<?php

include_once 'dashboard/assets/php/trajet/config.php';
include_once 'dashboard/assets/php/trajet/Model/Commande.php';
include_once 'dashboard/assets/php/trajet/Controller/CommandeC.php';
include_once 'dashboard/assets/php/trajet/Controller/TrajetF.php';
include_once 'dashboard/assets/php/trajet/Controller/UtilisateurC.php';




$commandeC = new CommandeC();
$trajetC = new TrajetC();
$utilisateurC = new UtilisateurC(); // Nouveau controller pour les utilisateurs

// Récupérer la liste des trajets avec les places disponibles
$trajets = $trajetC->ListeTrajets();

// Récupérer la liste des utilisateurs
$utilisateurs = $utilisateurC->listeUtilisateurs();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $commande = new Commande(
            $_POST['id_trajet'],
            $_POST['id_utilisateur'],
            $_POST['nb_places_reservees'],
            $_POST['statut_paiement']
        );
        
        $result = $commandeC->addCommande($commande);
        
        
    } catch (Exception $e) {
        $message = "Erreur: " . $e->getMessage();
    }
}
?>

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Réservation - GetRider</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
          --primary: #44d369;
          --primary-dark: #38b960;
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
            padding: 40px 20px;
        }

        h1 {
            font-size: 36px;
            font-weight: 500;
            margin-bottom: 30px;
            color: var(--secondary);
            text-align: center;
        }

        .form-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 30px;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--secondary);
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            transition: all 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(68, 211, 105, 0.2);
        }

        .error-input {
            border-color: #e74c3c !important;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.2) !important;
        }

        .error-message {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 5px;
            display: none;
        }

        .form-actions {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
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
            font-family: 'Poppins', sans-serif;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(68, 211, 105, 0.3);
        }

        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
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

        .places-disponibles {
            font-style: italic;
            color: #666;
            margin-top: 8px;
            font-size: 0.9rem;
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
        .footer-newsletter {
            display: flex;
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

        /* Toast notification */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border-radius: 8px;
            padding: 15px 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 9999;
            display: flex;
            align-items: center;
            max-width: 350px;
            transform: translateX(400px);
            opacity: 0;
            transition: all 0.4s ease;
        }
        
        .toast.show {
            transform: translateX(0);
            opacity: 1;
        }
        
        .toast.success {
            border-left: 4px solid var(--primary);
        }
        
        .toast.error {
            border-left: 4px solid #e74c3c;
        }
        
        .toast-icon {
            margin-right: 12px;
            font-size: 20px;
        }
        
        .toast.success .toast-icon {
            color: var(--primary);
        }
        
        .toast.error .toast-icon {
            color: #e74c3c;
        }
        
        .toast-content {
            flex: 1;
        }
        
        .toast-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--dark);
        }
        
        .toast-message {
            font-size: 0.9rem;
            color: var(--gray);
        }

        @media (max-width: 767px) {
            .page-header {
                padding: 15px;
            }
            .page-header__nav {
                display: none;
            }
            
            .container {
                padding: 20px 15px;
            }
            
            h1 {
                font-size: 28px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
            }
            
            .toast {
                max-width: 300px;
                left: 20px;
                right: 20px;
            }
        }
    </style>
    <meta content="Chernyh Mihail" name="author">
  <meta content="GetRider" name="description">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="HandheldFriendly" content="true">
  <meta name="format-detection" content="telephone=no">
  <meta content="IE=edge" http-equiv="X-UA-Compatible">
  <link rel="stylesheet" href="assets/css/uikit.min.css">
  <link rel="stylesheet" href="assets/css/all.min.css">
  <link rel="stylesheet" href="assets/css/datepicker.min.css">
  <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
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
            <div class="page-header__phone"><a class="uk-button uk-button-danger" href="tel:21629052284"> <img src="assets/img/call.svg" alt="call" data-uk-svg><span>+216 29 052 222</span></a></div>








            
    
    <!-- Toast notification -->
    <div id="toast" class="toast">
        <div class="toast-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">Success</div>
            <div class="toast-message">Votre message ici</div>
        </div>
    </div>

    <div class="container">
        <div class="form-container">
            <h1>Nouvelle Réservation</h1>
            
            <?php if (isset($message)): ?>
                <div class="message <?= strpos($message, 'succès') !== false ? 'success' : 'error' ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>
            
            <form action="" method="POST" id="reservationForm" novalidate>
                <div class="form-group">
                    <label for="id_trajet">Trajet:</label>
                    <select id="id_trajet" name="id_trajet" onchange="updatePlacesDisponibles(this.value)">
                        <option value="">Sélectionner un trajet</option>
                        <?php foreach ($trajets as $trajet): 
                            $places_utilisees = $trajet['nb_places_disponibles_max'] - $trajet['nb_places_disponibles'];
                        ?>
                            <option value="<?= $trajet['id_trajet'] ?>" 
                                    data-places-disponibles="<?= $trajet['nb_places_disponibles'] ?>"
                                    data-places-total="<?= $trajet['nb_places_disponibles_max'] ?>"
                                    data-prix="<?= $trajet['prix_par_place'] ?>">
                                <?= htmlspecialchars(
                                    $trajet['lieu_depart'] . ' → ' . $trajet['lieu_arrivee'] . 
                                    ' (' . date('d/m/Y H:i', strtotime($trajet['date_heure_depart'])) . 
                                    ', Places: ' . $places_utilisees . '/' . $trajet['nb_places_disponibles_max'] . 
                                    ', Prix: ' . number_format($trajet['prix_par_place'], 2) . '€)'
                                ) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="error-message" id="id_trajet_error"></div>
                    <div class="places-disponibles" id="places-disponibles-info">
                        <i class="fas fa-info-circle"></i> Sélectionnez un trajet pour voir les places disponibles
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="id_utilisateur">Utilisateur:</label>
                    <select id="id_utilisateur" name="id_utilisateur">
                        <option value="">Sélectionner un utilisateur</option>
                        <?php foreach ($utilisateurs as $utilisateur): ?>
                            <option value="<?= $utilisateur['id_utilisateur'] ?>">
                                <?= htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="error-message" id="id_utilisateur_error"></div>
                </div>
                
                <div class="form-group">
                    <label for="nb_places_reservees">Nombre de places:</label>
                    <input type="number" id="nb_places_reservees" name="nb_places_reservees" min="1">
                    <div class="error-message" id="nb_places_reservees_error"></div>
                    <div class="places-disponibles">
                        <i class="fas fa-chair"></i> Maximum: <span id="max-places">-</span> places disponibles
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="statut_paiement">Statut paiement:</label>
                    <select id="statut_paiement" name="statut_paiement">
                        <option value="">Sélectionner un statut</option>
                        <option value="en attente">En attente</option>
                        <option value="payé">Payé</option>
                        <option value="échoué">Échoué</option>
                    </select>
                    <div class="error-message" id="statut_paiement_error"></div>
                </div>
                
                <div class="form-group">
                    <label>Récapitulatif:</label>
                    <div id="order-summary" style="padding: 15px; background-color: #f8f9fa; border-radius: 8px; margin-top: 5px;">
                        <p>Veuillez compléter le formulaire pour voir le récapitulatif</p>
                    </div>
                </div>
                
                <div class="form-actions">
                    <a href="reservation.php" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-check"></i> Créer la réservation
                    </button>
                </div>
            </form>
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
                        <li><a href="mes_trajets.php">Find a Ride</a></li>
                        <li><a href="07_typography.html">Offer a Ride</a></li>
                        <li><a href="03_blog-1.html">News & Updates</a></li>
                        <li><a href="05_blog-post.php">Help Center</a></li>
                        <li><a href="reservation.php">Manage Reservations</a></li>
                    </ul>
                </div>

                <!-- Column 3: Contact -->
                <div class="footer-column">
                    <h4>Contact Us</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> contact@getrider.com</li>
                        <li><i class="fas fa-phone-alt"></i> +216 53 631 750</li>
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
                    <form class="footer-newsletter">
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Récupération des éléments du formulaire
            const form = document.getElementById('reservationForm');
            const trajetSelect = document.getElementById('id_trajet');
            const utilisateurSelect = document.getElementById('id_utilisateur');
            const nbPlacesInput = document.getElementById('nb_places_reservees');
            const statutSelect = document.getElementById('statut_paiement');
            const orderSummary = document.getElementById('order-summary');
            
            // Erreur éléments
            const trajetError = document.getElementById('id_trajet_error');
            const utilisateurError = document.getElementById('id_utilisateur_error');
            const nbPlacesError = document.getElementById('nb_places_reservees_error');
            const statutError = document.getElementById('statut_paiement_error');
            
            // Toast notification
            const toast = document.getElementById('toast');
            
            // Fonction pour montrer les erreurs
            function showError(element, errorElement, message) {
                element.classList.add('error-input');
                errorElement.textContent = message;
                errorElement.style.display = 'block';
                return false;
            }
            
            // Fonction pour cacher les erreurs
            function hideError(element, errorElement) {
                element.classList.remove('error-input');
                errorElement.style.display = 'none';
            }
            
            // Fonction pour afficher les toasts
            function showToast(type, title, message) {
                toast.className = 'toast ' + type;
                toast.querySelector('.toast-title').textContent = title;
                toast.querySelector('.toast-message').textContent = message;
                toast.querySelector('.toast-icon i').className = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
                
                toast.classList.add('show');
                
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 5000);
            }
            
            // Événements de validation en temps réel
            trajetSelect.addEventListener('change', function() {
                updatePlacesDisponibles(this.value);
                if (this.value === '') {
                    showError(this, trajetError, 'Veuillez sélectionner un trajet');
                } else {
                    hideError(this, trajetError);
                }
                updateOrderSummary();
            });
            
            utilisateurSelect.addEventListener('change', function() {
                if (this.value === '') {
                    showError(this, utilisateurError, 'Veuillez sélectionner un utilisateur');
                } else {
                    hideError(this, utilisateurError);
                }
                updateOrderSummary();
            });
            
            nbPlacesInput.addEventListener('input', function() {
                validateNbPlaces();
                updateOrderSummary();
            });
            
            statutSelect.addEventListener('change', function() {
                if (this.value === '') {
                    showError(this, statutError, 'Veuillez sélectionner un statut de paiement');
                } else {
                    hideError(this, statutError);
                }
                updateOrderSummary();
            });
            
            // Fonction de validation du nombre de places
            function validateNbPlaces() {
                const nbPlaces = nbPlacesInput.value;
                const maxPlaces = trajetSelect.options[trajetSelect.selectedIndex].getAttribute('data-places-disponibles');
                
                if (nbPlaces === '') {
                    return showError(nbPlacesInput, nbPlacesError, 'Veuillez indiquer le nombre de places');
                } else if (parseInt(nbPlaces) < 1) {
                    return showError(nbPlacesInput, nbPlacesError, 'Le nombre minimum de places est 1');
                } else if (maxPlaces && parseInt(nbPlaces) > parseInt(maxPlaces)) {
                    return showError(nbPlacesInput, nbPlacesError, `Le nombre maximum de places disponibles est ${maxPlaces}`);
                } else {
                    hideError(nbPlacesInput, nbPlacesError);
                    return true;
                }
            }
            
            // Mettre à jour le récapitulatif de commande
            function updateOrderSummary() {
                if (trajetSelect.value === '' || utilisateurSelect.value === '' || nbPlacesInput.value === '') {
                    orderSummary.innerHTML = '<p>Veuillez compléter le formulaire pour voir le récapitulatif</p>';
                    return;
                }
                
                const selectedTrajet = trajetSelect.options[trajetSelect.selectedIndex];
                const trajetText = selectedTrajet.textContent;
                const selectedUser = utilisateurSelect.options[utilisateurSelect.selectedIndex].textContent;
                const nbPlaces = nbPlacesInput.value;
                const statut = statutSelect.value;
                const prixUnitaire = parseFloat(selectedTrajet.getAttribute('data-prix')) || 0;
                const prixTotal = prixUnitaire * nbPlaces;
                
                orderSummary.innerHTML = `
                    <p><strong>Trajet:</strong> ${trajetText}</p>
                    <p><strong>Utilisateur:</strong> ${selectedUser}</p>
                    <p><strong>Places réservées:</strong> ${nbPlaces}</p>
                    <p><strong>Statut de paiement:</strong> ${statut || 'Non défini'}</p>
                    <p><strong>Prix unitaire:</strong> ${prixUnitaire.toFixed(2)} €</p>
                    <p><strong>Prix total:</strong> ${prixTotal.toFixed(2)} €</p>
                `;
            }
            
            // Validation du formulaire avant soumission
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Validation du trajet
                if (trajetSelect.value === '') {
                    isValid = showError(trajetSelect, trajetError, 'Veuillez sélectionner un trajet');
                } else {
                    hideError(trajetSelect, trajetError);
                }
                
                // Validation de l'utilisateur
                if (utilisateurSelect.value === '') {
                    isValid = showError(utilisateurSelect, utilisateurError, 'Veuillez sélectionner un utilisateur');
                } else {
                    hideError(utilisateurSelect, utilisateurError);
                }
                
                // Validation du nombre de places
                if (!validateNbPlaces()) {
                    isValid = false;
                }
                
                // Validation du statut
                if (statutSelect.value === '') {
                    isValid = showError(statutSelect, statutError, 'Veuillez sélectionner un statut de paiement');
                } else {
                    hideError(statutSelect, statutError);
                }
                
                if (!isValid) {
                    e.preventDefault();
                    showToast('error', 'Erreur', 'Veuillez corriger les erreurs du formulaire');
                    // Scroll to first error
                    const firstError = document.querySelector('.error-input');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstError.focus();
                    }
                } else {
                    // Si le formulaire est valide, on peut soit le soumettre normalement
                    // soit montrer un toast de succès si la soumission AJAX est implémentée.
                    showToast('success', 'Soumission', 'Formulaire validé avec succès');
                    // Le formulaire sera soumis normalement car preventDefault() n'est pas appelé
                }
            });
            
            // Mettre à jour les informations sur les places disponibles
            // Mettre à jour les informations sur les places disponibles
            window.updatePlacesDisponibles = function(trajetId) {
                const placesInfo = document.getElementById('places-disponibles-info');
                const maxPlacesSpan = document.getElementById('max-places');
                
                if (!trajetId) {
                    placesInfo.innerHTML = '<i class="fas fa-info-circle"></i> Sélectionnez un trajet pour voir les places disponibles';
                    maxPlacesSpan.textContent = '-';
                    return;
                }
                
                const selectedOption = document.querySelector(`option[value="${trajetId}"]`);
                if (selectedOption) {
                    const placesDisponibles = selectedOption.getAttribute('data-places-disponibles');
                    const placesTotal = selectedOption.getAttribute('data-places-total');
                    
                    placesInfo.innerHTML = `<i class="fas fa-info-circle"></i> ${placesDisponibles} places disponibles sur ${placesTotal} au total pour ce trajet`;
                    maxPlacesSpan.textContent = placesDisponibles;
                    
                    // Mettre à jour le max de l'input de nombre de places
                    document.getElementById('nb_places_reservees').setAttribute('max', placesDisponibles);
                }
            };
            
            // Initialiser le récapitulatif
            updateOrderSummary();
            
            <?php if (isset($message) && strpos($message, 'succès') !== false): ?>
            // Afficher un toast de succès si un message de succès est présent
            showToast('success', 'Succès', '<?= htmlspecialchars($message) ?>');
            <?php elseif (isset($message)): ?>
            // Afficher un toast d'erreur si un message d'erreur est présent
            showToast('error', 'Erreur', '<?= htmlspecialchars($message) ?>');
            <?php endif; ?>
        });
    </script>

  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/uikit.min.js"></script>
  <script src="assets/js/uikit-icons.min.js"></script>
  <script src="assets/js/datepicker.min.js"></script>
  <script src="assets/js/i18n/datepicker.en.js"></script>
  <script src="assets/js/main.js"></script>

</body>
</html>
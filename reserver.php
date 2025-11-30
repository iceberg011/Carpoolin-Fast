<?php

include_once 'config.php';
include_once 'dashboard/assets/php/trajet/Controller/TrajetF.php';
include_once 'dashboard/assets/php/trajet/Model/Trajet.php';




$trajetC = new TrajetC();
$conducteurs = $trajetC->getConducteurs();
$vehicules = $trajetC->getVehicules();

if (isset($_GET['annuler'])) {
    $id = $_GET['annuler'];
    $trajetC->supprimerTrajet($id);
    header("Location: mes_trajets.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver un trajet | GetRider</title>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin=""/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        /* Main Container */
        .main-container {
          max-width: 1200px;
          margin: 0 auto;
          padding: 30px 20px;
        }

        /* Form Styles */
        .form-container {
          background: #fff;
          border-radius: var(--border-radius);
          box-shadow: var(--box-shadow);
          padding: 30px;
          margin-bottom: 30px;
        }

        .form-title {
          font-family: 'Playfair Display', serif;
          font-size: 1.8rem;
          color: var(--secondary);
          margin-bottom: 20px;
          position: relative;
        }

        .form-title::after {
          content: '';
          position: absolute;
          bottom: -10px;
          left: 0;
          width: 60px;
          height: 3px;
          background: var(--primary);
        }

        .form-group {
          margin-bottom: 20px;
        }

        .form-group label {
          display: block;
          margin-bottom: 8px;
          font-weight: 500;
          color: var(--secondary);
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

        select.form-control {
          appearance: none;
          background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
          background-repeat: no-repeat;
          background-position: right 15px center;
          background-size: 16px 12px;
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

        /* Map Container */
        .map-container {
          background: #fff;
          border-radius: var(--border-radius);
          box-shadow: var(--box-shadow);
          padding: 20px;
          margin-bottom: 30px;
        }

        .map-title {
          font-family: 'Playfair Display', serif;
          font-size: 1.3rem;
          color: var(--secondary);
          margin-bottom: 15px;
        }

        #map {
          height: 500px;
          width: 100%;
          border-radius: var(--border-radius);
        }

        /* Map Instructions */
        .map-instructions {
          background-color: rgba(44, 62, 80, 0.9);
          color: white;
          padding: 12px 15px;
          border-radius: 6px;
          position: absolute;
          top: 10px;
          left: 10px;
          z-index: 1000;
          max-width: 250px;
          font-size: 0.9rem;
          line-height: 1.4;
          box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
        }

        .map-instructions p {
          margin-bottom: 8px;
        }

        /* Selection Mode Toggle */
        .selection-mode {
          position: absolute;
          top: 10px;
          right: 10px;
          z-index: 1000;
          background: white;
          border-radius: var(--border-radius);
          box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
          padding: 10px;
        }

        .selection-mode button {
          margin: 5px;
          padding: 8px 12px;
          border: none;
          border-radius: 4px;
          cursor: pointer;
          font-weight: 500;
          transition: all 0.2s ease;
        }

        .selection-mode button.active {
          background-color: var(--primary);
          color: white;
        }

        .coordinates-info {
          font-size: 0.8rem;
          color: var(--gray);
          margin-top: 5px;
        }

        .error-message {
          color: #dc3545;
          font-size: 0.875rem;
          margin-top: 5px;
          display: none;
        }

        .is-invalid {
          border-color: #dc3545 !important;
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

        /* Responsive */
        @media (max-width: 768px) {
          .page-header {
            padding: 15px;
          }
          .page-header__nav {
            display: none;
          }
          
          .main-container {
            padding: 20px 15px;
          }
          
          .form-container, .map-container {
            padding: 20px;
          }
          
          .form-title {
            font-size: 1.5rem;
          }
          
          #map {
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
        <div class="page-header__container">
            <div class="page-header__left">
                <a href="index.html">
                    <img src="logo.png" alt="GetRider Logo">
                </a>
            </div>
            <nav class="page-header__nav">
                <ul>
                    <li><a href="mes_trajets.php">Find a Ride</a></li>
                    <li><a href="07_typography.html">Offer a Ride</a></li>
                    <li><a href="03_blog-1.html">News</a></li>
                    <li><a href="05_blog-post.php">Help</a></li>
                </ul>
            </nav>
            <div class="page-header__right">
                <a href="tel:21653631750"><i class="fas fa-phone"></i> +216 53631750</a>
            </div>
        </div>
    </header>

    <div class="main-container">
        <div class="form-container">
            <h1 class="form-title">Réserver un trajet</h1>
            <form id="reservationForm" method="POST" action="mes_trajets.php">
                <div class="form-group">
                    <label for="id_conducteur">Conducteur :</label>
                    <select class="form-control" name="id_conducteur" id="id_conducteur">
                        <option value="">Choisir un conducteur</option>
                        <?php foreach ($conducteurs as $conducteur): ?>
                            <option value="<?= $conducteur['id_utilisateur'] ?>"><?= $conducteur['nom'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="error-message" id="conducteur-error">Veuillez sélectionner un conducteur</div>
                </div>

                <div class="form-group">
                    <label for="id_vehicule">Véhicule :</label>
                    <select class="form-control" name="id_vehicule" id="id_vehicule">
                        <option value="">Choisir un véhicule</option>
                        <?php foreach ($vehicules as $vehicule): ?>
                            <option value="<?= $vehicule['id_vehicule'] ?>"><?= $vehicule['marque'] . ' ' . $vehicule['modele'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="error-message" id="vehicule-error">Veuillez sélectionner un véhicule</div>
                </div>

                <div class="form-group">
                    <label for="lieu_depart_search">Lieu de départ :</label>
                    <input type="text" class="form-control" id="lieu_depart_search" placeholder="Cliquez sur la carte pour sélectionner le départ" readonly>
                    <input type="hidden" id="lieu_depart_latlng" name="lieu_depart_latlng">
                    <input type="hidden" id="lieu_depart" name="lieu_depart">
                    <div class="error-message" id="depart-error">Veuillez sélectionner un lieu de départ</div>
                </div>

                <div class="form-group">
                    <label for="lieu_arrivee_search">Lieu d'arrivée :</label>
                    <input type="text" class="form-control" id="lieu_arrivee_search" placeholder="Cliquez sur la carte pour sélectionner l'arrivée" readonly>
                    <input type="hidden" id="lieu_arrivee_latlng" name="lieu_arrivee_latlng">
                    <input type="hidden" id="lieu_arrivee" name="lieu_arrivee">
                    <div class="error-message" id="arrivee-error">Veuillez sélectionner un lieu d'arrivée</div>
                </div>

                <div class="form-group">
                    <label for="date_heure_depart">Date et heure de départ :</label>
                    <input type="datetime-local" class="form-control" name="date_heure_depart" id="date_heure_depart" >
                    <div class="error-message" id="date_depart-error">Veuillez sélectionner une date et heure de départ valide</div>
                </div>

                <div class="form-group">
                    <label for="date_heure_arrivee_prevue">Date et heure d'arrivée prévue :</label>
                    <input type="datetime-local" class="form-control" name="date_heure_arrivee_prevue" id="date_heure_arrivee_prevue">
                    <div class="error-message" id="date_arrivee-error">Veuillez sélectionner une date et heure d'arrivée valide</div>
                </div>

                <div class="form-group">
                    <label for="nb_places_disponibles">Nombre de places disponibles :</label>
                    <input type="number" class="form-control" name="nb_places_disponibles" id="nb_places_disponibles" min="1" >
                    <div class="error-message" id="places-error">Veuillez entrer un nombre de places valide (minimum 1)</div>
                </div>

                <div class="form-group">
                    <label for="prix_par_place">Prix par place :</label>
                    <input type="number" class="form-control" name="prix_par_place" id="prix_par_place" step="0.01" min="0">
                    <div class="error-message" id="prix-error">Veuillez entrer un prix valide (minimum 0)</div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Réserver
                </button>
            </form>
        </div>

        <div class="map-container">
            <h2 class="map-title">Visualisation de l'itinéraire</h2>
            <div id="map">
                <div class="map-instructions">
                    <p>Pour sélectionner votre trajet :</p>
                    <p>1. Cliquez sur "Mode Départ"</p>
                    <p>2. Cliquez sur la carte pour sélectionner votre point de départ</p>
                    <p>3. Cliquez sur "Mode Arrivée"</p>
                    <p>4. Cliquez sur la carte pour sélectionner votre point d'arrivée</p>
                </div>
                
                <div class="selection-mode">
                    <button id="mode-depart" class="active">Mode Départ</button>
                    <button id="mode-arrivee">Mode Arrivée</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="page-footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h4>About GetRider</h4>
                    <p>
                        GetRider connects drivers and passengers for safe, affordable, and eco-friendly carpooling. 
                        Join our community to reduce costs and carbon footprints together.
                    </p>
                </div>

                <div class="footer-column">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="mes_trajets.php">Find a Ride</a></li>
                        <li><a href="07_typography.html">Offer a Ride</a></li>
                        <li><a href="03_blog-1.html">News & Updates</a></li>
                        <li><a href="05_blog-post.php">Help Center</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Contact Us</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> contact@getrider.com</li>
                        <li><i class="fas fa-phone-alt"></i> +216 53 631 750</li>
                        <li><i class="fas fa-map-marker-alt"></i> Tunis, Tunisia</li>
                    </ul>
                </div>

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

            <div class="footer-copyright">
                <p>&copy; 2025 GetRider. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    
    <script>
        // Initialisation de la carte
        const map = L.map('map').setView([33.8869, 9.5375], 6); // Centré sur la Tunisie

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Variables pour le contrôle d'itinéraire et les marqueurs
        let routingControl;
        let departMarker, arriveeMarker;
        
        // Variable pour le mode de sélection actuel (départ ou arrivée)
        let selectionMode = 'depart';
        
        // Boutons pour changer le mode de sélection
        const btnModeDepart = document.getElementById('mode-depart');
        const btnModeArrivee = document.getElementById('mode-arrivee');
        
        // Activer le mode départ par défaut
        btnModeDepart.classList.add('active');
        btnModeArrivee.classList.remove('active');
        
        // Gestion des clics sur les boutons de mode
        btnModeDepart.addEventListener('click', function() {
            selectionMode = 'depart';
            btnModeDepart.classList.add('active');
            btnModeArrivee.classList.remove('active');
        });
        
        btnModeArrivee.addEventListener('click', function() {
            selectionMode = 'arrivee';
            btnModeDepart.classList.remove('active');
            btnModeArrivee.classList.add('active');
        });
        
        // Gestion du clic sur la carte
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            // Récupérer l'adresse du lieu cliqué avec l'API Nominatim (reverse geocoding)
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1&accept-language=fr`)
                .then(response => response.json())
                .then(data => {
                    const displayName = data.display_name;
                    
                    // Mettre à jour les champs selon le mode de sélection
                    if (selectionMode === 'depart') {
                        document.getElementById('lieu_depart_search').value = displayName;
                        document.getElementById('lieu_depart_latlng').value = `${lat},${lng}`;
                        document.getElementById('lieu_depart').value = displayName;
                        updateDepartMarker([lat, lng], displayName);
                        hideError('depart-error');
                    } else {
                        document.getElementById('lieu_arrivee_search').value = displayName;
                        document.getElementById('lieu_arrivee_latlng').value = `${lat},${lng}`;
                        document.getElementById('lieu_arrivee').value = displayName;
                        updateArriveeMarker([lat, lng], displayName);
                        hideError('arrivee-error');
                    }
                    
                    // Mettre à jour l'itinéraire
                    updateRoute();
                })
                .catch(error => {
                    console.error('Erreur de reverse geocoding:', error);
                    
                    // En cas d'erreur, utiliser les coordonnées brutes
                    const displayName = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                    
                    if (selectionMode === 'depart') {
                        document.getElementById('lieu_depart_search').value = displayName;
                        document.getElementById('lieu_depart_latlng').value = `${lat},${lng}`;
                        document.getElementById('lieu_depart').value = displayName;
                        updateDepartMarker([lat, lng], displayName);
                        hideError('depart-error');
                    } else {
                        document.getElementById('lieu_arrivee_search').value = displayName;
                        document.getElementById('lieu_arrivee_latlng').value = `${lat},${lng}`;
                        document.getElementById('lieu_arrivee').value = displayName;
                        updateArriveeMarker([lat, lng], displayName);
                        hideError('arrivee-error');
                    }
                    
                    // Mettre à jour l'itinéraire
                    updateRoute();
                });
        });

        // Fonction pour mettre à jour le marqueur de départ
        function updateDepartMarker(coords, lieu) {
            if (departMarker) {
                map.removeLayer(departMarker);
            }

            departMarker = L.marker([coords[0], coords[1]], {
                icon: L.divIcon({
                    className: 'depart-marker',
                    html: '🟢',
                    iconSize: [20, 20]
                })
            }).addTo(map);

            departMarker.bindPopup(`<b>Départ:</b> ${lieu}`).openPopup();
            
            // Passer automatiquement en mode arrivée après avoir sélectionné le départ
            if (!arriveeMarker) {
                selectionMode = 'arrivee';
                btnModeDepart.classList.remove('active');
                btnModeArrivee.classList.add('active');
            }
        }

        // Fonction pour mettre à jour le marqueur d'arrivée
        function updateArriveeMarker(coords, lieu) {
            if (arriveeMarker) {
                map.removeLayer(arriveeMarker);
            }

            arriveeMarker = L.marker([coords[0], coords[1]], {
                icon: L.divIcon({
                    className: 'arrivee-marker',
                    html: '🔴',
                    iconSize: [20, 20]
                })
            }).addTo(map);

            arriveeMarker.bindPopup(`<b>Arrivée:</b> ${lieu}`).openPopup();
        }

        // Fonction pour mettre à jour l'itinéraire entre les deux points
        function updateRoute() {
            const departValue = document.getElementById('lieu_depart_latlng').value;
            const arriveeValue = document.getElementById('lieu_arrivee_latlng').value;

            if (departValue && arriveeValue) {
                const departCoords = departValue.split(',').map(parseFloat);
                const arriveeCoords = arriveeValue.split(',').map(parseFloat);

                // Supprimer l'ancien itinéraire s'il existe
                if (routingControl) {
                    map.removeControl(routingControl);
                }

                // Créer un nouvel itinéraire
                routingControl = L.Routing.control({
                    waypoints: [
                        L.latLng(departCoords[0], departCoords[1]),
                        L.latLng(arriveeCoords[0], arriveeCoords[1])
                    ],
                    routeWhileDragging: true,
                    showAlternatives: false,
                    fitSelectedRoutes: true,
                    lineOptions: {
                        styles: [{ color: '#2196F3', opacity: 0.7, weight: 5 }]  // Couleur bleue
                    },
                    addWaypoints: false,
                    draggableWaypoints: false,
                    router: L.Routing.osrmv1({
                        serviceUrl: 'https://router.project-osrm.org/route/v1'
                    })
                }).addTo(map);

                // Ajuster la vue de la carte pour afficher l'ensemble de l'itinéraire
                const bounds = L.latLngBounds([
                    [departCoords[0], departCoords[1]],
                    [arriveeCoords[0], arriveeCoords[1]]
                ]);
                map.fitBounds(bounds, { padding: [50, 50] });
            }
        }

        // Contrôle de saisie du formulaire
        document.getElementById('reservationForm').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validation du conducteur
            const conducteur = document.getElementById('id_conducteur');
            if (conducteur.value === '') {
                showError('conducteur-error', conducteur);
                isValid = false;
            } else {
                hideError('conducteur-error', conducteur);
            }
            
            // Validation du véhicule
            const vehicule = document.getElementById('id_vehicule');
            if (vehicule.value === '') {
                showError('vehicule-error', vehicule);
                isValid = false;
            } else {
                hideError('vehicule-error', vehicule);
            }
            
            // Validation du lieu de départ
            const depart = document.getElementById('lieu_depart_search');
            if (depart.value === '') {
                showError('depart-error', depart);
                isValid = false;
            } else {
                hideError('depart-error', depart);
            }
            
            // Validation du lieu d'arrivée
            const arrivee = document.getElementById('lieu_arrivee_search');
            if (arrivee.value === '') {
                showError('arrivee-error', arrivee);
                isValid = false;
            } else {
                hideError('arrivee-error', arrivee);
            }
            
            // Validation de la date de départ
            const dateDepart = document.getElementById('date_heure_depart');
            if (!dateDepart.value || new Date(dateDepart.value) < new Date()) {
                showError('date_depart-error', dateDepart);
                isValid = false;
            } else {
                hideError('date_depart-error', dateDepart);
            }
            
            // Validation de la date d'arrivée
            const dateArrivee = document.getElementById('date_heure_arrivee_prevue');
            if (!dateArrivee.value || new Date(dateArrivee.value) <= new Date(dateDepart.value)) {
                showError('date_arrivee-error', dateArrivee);
                isValid = false;
            } else {
                hideError('date_arrivee-error', dateArrivee);
            }
            
            // Validation du nombre de places
            const places = document.getElementById('nb_places_disponibles');
            if (!places.value || parseInt(places.value) < 1) {
                showError('places-error', places);
                isValid = false;
            } else {
                hideError('places-error', places);
            }
            
            // Validation du prix
            const prix = document.getElementById('prix_par_place');
            if (!prix.value || parseFloat(prix.value) <= 0) {
                showError('prix-error', prix);
                isValid = false;
            } else {
                hideError('prix-error', prix);
            }
            
            if (!isValid) {
                e.preventDefault();
                // Faire défiler jusqu'au premier champ invalide
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        // Fonction pour afficher un message d'erreur
        function showError(errorId, inputElement = null) {
            const errorElement = document.getElementById(errorId);
            errorElement.style.display = 'block';
            
            if (inputElement) {
                inputElement.classList.add('is-invalid');
            }
        }

        // Fonction pour masquer un message d'erreur
        function hideError(errorId, inputElement = null) {
            const errorElement = document.getElementById(errorId);
            errorElement.style.display = 'none';
            
            if (inputElement) {
                inputElement.classList.remove('is-invalid');
            }
        }

        // Validation en temps réel pour les champs numériques
        document.getElementById('nb_places_disponibles').addEventListener('input', function() {
            const value = parseInt(this.value);
            if (!this.value || value < 1) {
                showError('places-error', this);
            } else {
                hideError('places-error', this);
            }
        });

        document.getElementById('prix_par_place').addEventListener('input', function() {
            const value = parseFloat(this.value);
            if (!this.value || value <= 0) {
                showError('prix-error', this);
            } else {
                hideError('prix-error', this);
            }
        });

        // Validation des dates en temps réel
        document.getElementById('date_heure_depart').addEventListener('change', function() {
            if (!this.value || new Date(this.value) < new Date()) {
                showError('date_depart-error', this);
            } else {
                hideError('date_depart-error', this);
                
                // Vérifier aussi la date d'arrivée
                const dateArrivee = document.getElementById('date_heure_arrivee_prevue');
                if (dateArrivee.value && new Date(dateArrivee.value) <= new Date(this.value)) {
                    showError('date_arrivee-error', dateArrivee);
                } else {
                    hideError('date_arrivee-error', dateArrivee);
                }
            }
        });

        document.getElementById('date_heure_arrivee_prevue').addEventListener('change', function() {
            const dateDepart = document.getElementById('date_heure_depart');
            if (!this.value || (dateDepart.value && new Date(this.value) <= new Date(dateDepart.value))) {
                showError('date_arrivee-error', this);
            } else {
                hideError('date_arrivee-error', this);
            }
        });
    </script>
</body>
</html>
<?php


include_once '../config.php';
include_once '../Model/Commande.php';
include_once '../Controller/CommandeC.php';
include_once '../Controller/TrajetC.php';
include_once '../Controller/UtilisateurC.php';



// Initialisation des contrôleurs
$commandeC = new CommandeC();
$trajetC = new TrajetC();
$utilisateurC = new UtilisateurC();

// Récupération des données
$trajets = $trajetC->ListeTrajets();
$utilisateurs = $utilisateurC->listeUtilisateurs();

// Traitement du formulaire
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id_trajet'])) {
    try {
        // Validation des données
        $id_trajet = (int)$_POST['id_trajet'];
        $id_utilisateur = (int)$_POST['id_utilisateur'];
        $nb_places = (int)$_POST['nb_places_reservees'];
        $statut_paiement = htmlspecialchars($_POST['statut_paiement']);

        // Création de la commande
        $commande = new Commande($id_trajet, $id_utilisateur, $nb_places, $statut_paiement);
        
        // Ajout de la commande et mise à jour des places
        if ($commandeC->addCommande($commande) && $trajetC->updatePlacesDisponibles($id_trajet, $nb_places)) {
            $message = "Réservation créée avec succès!";
            
            unset($_POST);
            header("Refresh: 3; url=".$_SERVER['PHP_SELF']); 
        } else {
            $message = "Erreur: Places insuffisantes disponibles";
        }
    } catch (Exception $e) {
        $message = "Erreur: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Réservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2e7d32;
            --primary-hover: #1b5e20;
            --secondary-color: #212121;
            --accent-color: #4caf50;
            --accent-hover: #388e3c;
            --light-color: #f8f9fa;
            --dark-color: #121212;
            --text-primary: #212529;
            --text-secondary: #495057;
            --success-color: #4caf50;
            --danger-color: #f44336;
            --warning-color: #ff9800;
            --info-color: #2196f3;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 6px 24px rgba(0, 0, 0, 0.12);
            --border-radius: 12px;
            --border-radius-sm: 8px;
            --transition-speed: 0.3s;
            --table-row-hover: rgba(46, 125, 50, 0.05);
            --table-border: rgba(0, 0, 0, 0.08);
            --gold-accent: #d4af37;
        }

        [data-theme="dark"] {
            --primary-color: #388e3c;
            --primary-hover: #4caf50;
            --secondary-color: #121212;
            --accent-color: #66bb6a;
            --accent-hover: #81c784;
            --light-color: #1e1e1e;
            --dark-color: #f8f9fa;
            --text-primary: #f8f9fa;
            --text-secondary: #adb5bd;
            --table-row-hover: rgba(76, 175, 80, 0.1);
            --table-border: rgba(255, 255, 255, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: background-color var(--transition-speed), color var(--transition-speed);
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--light-color);
            color: var(--text-primary);
            line-height: 1.65;
            font-size: 15px;
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .form-container {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 30px;
            margin-bottom:10%;
            border: 1px solid var(--table-border);
        }

        [data-theme="dark"] .form-container {
            background-color: var(--secondary-color);
            border-color: rgba(255, 255, 255, 0.1);
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        /* Messages */
        .message {
            padding: 14px 20px;
            margin-bottom: 24px;
            border-radius: var(--border-radius-sm);
            display: flex;
            align-items: center;
            animation: slideIn 0.3s ease-out;
            font-size: 14px;
            border-left: 4px solid transparent;
        }

        .message i {
            margin-right: 12px;
            font-size: 16px;
        }

        .success { 
            background-color: rgba(76, 175, 80, 0.15); 
            color: var(--success-color); 
            border-left-color: var(--success-color);
        }

        .error { 
            background-color: rgba(244, 67, 54, 0.15); 
            color: var(--danger-color); 
            border-left-color: var(--danger-color);
        }

        /* Form elements */
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 8px;
            display: block;
        }

        .form-select, .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--table-border);
            border-radius: var(--border-radius-sm);
            background-color: white;
            color: var(--text-primary);
            font-size: 15px;
            transition: all var(--transition-speed);
        }

        [data-theme="dark"] .form-select,
        [data-theme="dark"] .form-control {
            background-color: var(--secondary-color);
            border-color: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
        }

        .form-select:focus, .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(46, 125, 50, 0.2);
        }

        .form-text {
            font-size: 13px;
            color: var(--text-secondary);
            margin-top: 6px;
        }

        .error-message {
            color: var(--danger-color);
            font-size: 13px;
            margin-top: 5px;
            display: none;
        }

        .is-invalid {
            border-color: var(--danger-color) !important;
        }

        /* Trajet option styling */
        .trajet-option {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }

        .trajet-info {
            flex: 1;
        }

        .trajet-places {
            min-width: 120px;
            text-align: right;
            margin-left: 15px;
        }

        .trajet-prix {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Buttons */
        .btn {
            padding: 10px 18px;
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 14px;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn i {
            margin-right: 8px;
            font-size: 14px;
        }

        .btn-secondary {
            background-color: var(--text-secondary);
            color: white;
        }
        .btn-secondary:hover {
            background-color: #343a40;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 2px 6px rgba(46, 125, 50, 0.3);
        }
        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.4);
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        /* Price display */
        #prix-total {
            font-weight: 600;
            color: var(--primary-color);
        }

        /* Animation */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
                font-size: 14px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            h2 {
                font-size: 1.5rem;
            }
            
            .trajet-option {
                flex-direction: column;
            }
            
            .trajet-places {
                text-align: left;
                margin-left: 0;
                margin-top: 5px;
            }
            
            .button-group {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Nouvelle Réservation</h2>
            
            <?php if ($message): ?>
                <div class="message <?= strpos($message, 'succès') !== false ? 'success' : 'error' ?>">
                    <i class="fas <?= strpos($message, 'succès') !== false ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="reservationForm">
                <div class="form-group">
                    <label for="id_trajet" class="form-label">Trajet:</label>
                    <select class="form-select" id="id_trajet" name="id_trajet">
                        <option value="">Sélectionner un trajet</option>
                        <?php foreach ($trajets as $trajet): 
                            $places_dispo = $trajet['nb_places_disponibles'] ?? 0;
                            $places_max = $trajet['nb_places_disponibles_max'] ?? 0;
                            $places_utilisees = $places_max - $places_dispo;
                        ?>
                            <option value="<?= $trajet['id_trajet'] ?>" 
                                    data-places="<?= $places_dispo ?>"
                                    data-prix="<?= $trajet['prix_par_place'] ?? 0 ?>">
                                <div class="trajet-option">
                                    <span class="trajet-info">
                                        <?= htmlspecialchars($trajet['lieu_depart'] . ' → ' . $trajet['lieu_arrivee']) ?>
                                        (<?= date('d/m/Y H:i', strtotime($trajet['date_heure_depart'])) ?>)
                                    </span>
                                    <span class="trajet-places">
                                        Places: <?= $places_utilisees ?>/<?= $places_max ?>
                                        <span class="trajet-prix">
                                            <?= number_format($trajet['prix_par_place'] ?? 0, 2) ?>€
                                        </span>
                                    </span>
                                </div>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="error-message" id="trajet-error">Veuillez sélectionner un trajet</div>
                    <div class="form-text" id="places-disponibles-info">
                        Sélectionnez un trajet pour voir les places disponibles
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="id_utilisateur" class="form-label">Passager:</label>
                            <select class="form-select" id="id_utilisateur" name="id_utilisateur">
                                <option value="">Sélectionner un passager</option>
                                <?php foreach ($utilisateurs as $user): ?>
                                    <option value="<?= $user['id_utilisateur'] ?>">
                                        <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="error-message" id="utilisateur-error">Veuillez sélectionner un passager</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nb_places_reservees" class="form-label">Nombre de places:</label>
                            <input type="number" class="form-control" id="nb_places_reservees" 
                                   name="nb_places_reservees" min="1" value="1">
                            <div class="error-message" id="places-error">Veuillez entrer un nombre valide (min: 1)</div>
                            <div class="form-text">
                                Maximum: <span id="max-places">-</span> places disponibles
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="statut_paiement" class="form-label">Statut paiement:</label>
                    <select class="form-select" id="statut_paiement" name="statut_paiement" >
                        <option value="en attente">En attente</option>
                        <option value="payé">Payé</option>
                        <option value="annulé">Annulé</option>
                    </select>
                </div>
                
                <div class="button-group">
                    <a href="liste_reservations.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                    <button type="submit" class="btn btn-primary" id="submit-btn">
                        <i class="fas fa-check-circle"></i> Confirmer la réservation
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('reservationForm');
            const trajetSelect = document.getElementById('id_trajet');
            const utilisateurSelect = document.getElementById('id_utilisateur');
            const placesInput = document.getElementById('nb_places_reservees');
            const placesInfo = document.getElementById('places-disponibles-info');
            const maxPlacesSpan = document.getElementById('max-places');
            const submitBtn = document.getElementById('submit-btn');
            
            // Messages d'erreur
            const errorMessages = {
                trajet: document.getElementById('trajet-error'),
                utilisateur: document.getElementById('utilisateur-error'),
                places: document.getElementById('places-error')
            };
            
            // Validation des champs
            function validateField(field, errorElement, validationFn) {
                const isValid = validationFn(field.value);
                if (!isValid) {
                    field.classList.add('is-invalid');
                    errorElement.style.display = 'block';
                } else {
                    field.classList.remove('is-invalid');
                    errorElement.style.display = 'none';
                }
                return isValid;
            }
            
            // Fonctions de validation
            const validations = {
                trajet: value => value !== '',
                utilisateur: value => value !== '',
                places: value => {
                    const max = parseInt(placesInput.max) || 0;
                    const val = parseInt(value) || 0;
                    return val > 0 && (max === 0 || val <= max);
                }
            };
            
            // Validation en temps réel
            trajetSelect.addEventListener('change', function() {
                validateField(trajetSelect, errorMessages.trajet, validations.trajet);
                updatePlacesInfo();
            });
            
            utilisateurSelect.addEventListener('change', function() {
                validateField(utilisateurSelect, errorMessages.utilisateur, validations.utilisateur);
            });
            
            placesInput.addEventListener('input', function() {
                validateField(placesInput, errorMessages.places, validations.places);
                updateTotalPrice();
            });
            
            // Mise à jour des informations sur les places
            function updatePlacesInfo() {
                const selectedOption = trajetSelect.options[trajetSelect.selectedIndex];
                const placesDispo = selectedOption.getAttribute('data-places');
                const prix = selectedOption.getAttribute('data-prix');
                
                if (placesDispo && prix) {
                    placesInfo.innerHTML = `
                        <strong>Places disponibles:</strong> ${placesDispo} 
                        | <strong>Prix par place:</strong> ${parseFloat(prix).toFixed(2)}€
                        | <strong>Total:</strong> <span id="prix-total">${parseFloat(prix).toFixed(2)}</span>€
                    `;
                    maxPlacesSpan.textContent = placesDispo;
                    placesInput.max = placesDispo;
                    placesInput.value = Math.min(1, placesDispo);
                    
                    // Re-valider le champ places après mise à jour
                    validateField(placesInput, errorMessages.places, validations.places);
                } else {
                    placesInfo.textContent = 'Sélectionnez un trajet pour voir les places disponibles';
                    maxPlacesSpan.textContent = '-';
                }
            }
            
            // Mise à jour du prix total
            function updateTotalPrice() {
                const selectedOption = trajetSelect.options[trajetSelect.selectedIndex];
                const prix = selectedOption.getAttribute('data-prix');
                if (prix) {
                    const nbPlaces = parseInt(placesInput.value) || 0;
                    document.getElementById('prix-total').textContent = (nbPlaces * prix).toFixed(2);
                }
            }
            
            // Validation du formulaire
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Valider tous les champs
                const isTrajetValid = validateField(trajetSelect, errorMessages.trajet, validations.trajet);
                const isUtilisateurValid = validateField(utilisateurSelect, errorMessages.utilisateur, validations.utilisateur);
                const isPlacesValid = validateField(placesInput, errorMessages.places, validations.places);
                
                if (isTrajetValid && isUtilisateurValid && isPlacesValid) {
                    // Soumettre le formulaire si tout est valide
                    form.submit();
                } else {
                    // Afficher un message d'erreur général
                    alert('Veuillez corriger les erreurs dans le formulaire');
                }
            });
            
            // Déclencher l'événement change au chargement si un trajet est déjà sélectionné
            if (trajetSelect.value) {
                trajetSelect.dispatchEvent(new Event('change'));
            }
            
            // Theme synchronization script
            if (window.parent !== window) {
                const syncTheme = () => {
                    const parentTheme = window.parent.document.documentElement.getAttribute('data-theme');
                    document.documentElement.setAttribute('data-theme', parentTheme || 'light');
                };
                
                syncTheme();
                
                const observer = new MutationObserver(syncTheme);
                observer.observe(window.parent.document.documentElement, {
                    attributes: true,
                    attributeFilter: ['data-theme']
                });
            } else {
                const savedTheme = localStorage.getItem('theme') || 'light';
                document.documentElement.setAttribute('data-theme', savedTheme);
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('reservationForm');
        const trajetSelect = document.getElementById('id_trajet');
        const utilisateurSelect = document.getElementById('id_utilisateur');
        const placesInput = document.getElementById('nb_places_reservees');
        const statutPaiement = document.getElementById('statut_paiement');
        const maxPlacesSpan = document.getElementById('max-places');
        const placesInfo = document.getElementById('places-disponibles-info');

        // Messages d'erreur
        const errorTrajet = document.getElementById('trajet-error');
        const errorUtilisateur = document.getElementById('utilisateur-error');
        const errorPlaces = document.getElementById('places-error');

        // Actualise les infos du trajet sélectionné
        trajetSelect.addEventListener('change', function () {
            const selectedOption = trajetSelect.options[trajetSelect.selectedIndex];
            const placesDispo = selectedOption.dataset.places;
            if (placesDispo) {
                maxPlacesSpan.textContent = placesDispo;
                placesInfo.textContent = `${placesDispo} places disponibles`;
                placesInfo.style.color = "inherit";
            } else {
                maxPlacesSpan.textContent = "-";
                placesInfo.textContent = "Sélectionnez un trajet pour voir les places disponibles";
                placesInfo.style.color = "var(--danger-color)";
            }
        });

        form.addEventListener('submit', function (e) {
            let isValid = true;

            // Réinitialise les erreurs
            [errorTrajet, errorUtilisateur, errorPlaces].forEach(el => el.style.display = 'none');
            [trajetSelect, utilisateurSelect, placesInput].forEach(el => el.classList.remove('is-invalid'));

            // Trajet valide
            if (!trajetSelect.value) {
                errorTrajet.style.display = 'block';
                trajetSelect.classList.add('is-invalid');
                isValid = false;
            }

            // Utilisateur valide
            if (!utilisateurSelect.value) {
                errorUtilisateur.style.display = 'block';
                utilisateurSelect.classList.add('is-invalid');
                isValid = false;
            }

            // Nombre de places valide
            const nbPlaces = parseInt(placesInput.value);
            const maxPlaces = parseInt(trajetSelect.options[trajetSelect.selectedIndex].dataset.places || 0);

            if (isNaN(nbPlaces) || nbPlaces < 1 || nbPlaces > maxPlaces) {
                errorPlaces.style.display = 'block';
                placesInput.classList.add('is-invalid');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault(); // Stop le formulaire si erreurs
            }
        });
    });
    </script>
</body>
</html>
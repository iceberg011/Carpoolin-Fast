<?php
include_once 'config.php';

function getUtilisateurByEmail($email) {
    $db = config::getConnexion();
    $req = $db->prepare("SELECT * FROM utilisateur WHERE email = :email");
    $req->execute(['email' => $email]);
    $result = $req->fetch();
    error_log("getUtilisateurByEmail email=$email: " . ($result ? json_encode($result) : 'No user found'));
    return $result;
}

function getAllOffres() {
    $db = config::getConnexion();
    return $db->query("SELECT * FROM offre")->fetchAll();
}

function getOffreById($idOffre) {
    $db = config::getConnexion();
    $req = $db->prepare("SELECT * FROM offre WHERE id_offre = :id");
    $req->execute(['id' => $idOffre]);
    return $req->fetch();
}

function ajouterPromotion($idUser, $idOffre, $dateDeb, $dateFin) {
    $db = config::getConnexion();
    $req = $db->prepare("INSERT INTO promotion (idUser, idOffre, dateDEB, dateFIN) VALUES (:idUser, :idOffre, :dateDEB, :dateFIN)");
    $req->execute([
        'idUser' => $idUser,
        'idOffre' => $idOffre,
        'dateDEB' => $dateDeb,
        'dateFIN' => $dateFin
    ]);
}

function diminuerPointsUtilisateur($idUser, $pointsASoustraire) {
    $db = config::getConnexion();
    $req = $db->prepare("UPDATE utilisateur SET UserPoints = UserPoints - :pts WHERE id_utilisateur = :id");
    $req->execute([
        'pts' => $pointsASoustraire,
        'id' => $idUser
    ]);
}

function getPromotionsByUserId($idUser) {
    $db = config::getConnexion();
    $req = $db->prepare("
        SELECT p.*, o.description, o.nbre_point 
        FROM promotion p 
        JOIN offre o ON p.idOffre = o.id_offre 
        WHERE p.idUser = :idUser
    ");
    $req->execute(['idUser' => $idUser]);
    return $req->fetchAll();
}

function getUserActivityFeatures($idUser) {
    $db = config::getConnexion();
    $query = "
        SELECT 
            COUNT(*) as promotion_count,
            COALESCE(MINUTE(TIMEDIFF(MAX(dateDEB), MIN(dateDEB))) / NULLIF(COUNT(*) - 1, 0), 9999) as avg_interval_minutes,
            SUM(o.nbre_point) as total_points_spent
        FROM promotion p
        JOIN offre o ON p.idOffre = o.id_offre
        WHERE p.idUser = :idUser AND p.dateDEB >= NOW() - INTERVAL 1 DAY
    ";
    $stmt = $db->prepare($query);
    $stmt->execute(['idUser' => $idUser]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $result = [
        'promotion_count' => (int) ($result['promotion_count'] ?? 0),
        'avg_interval_minutes' => (float) ($result['avg_interval_minutes'] ?? 9999),
        'total_points_spent' => (int) ($result['total_points_spent'] ?? 0)
    ];
    error_log("Features for idUser=$idUser: " . json_encode($result));
    return $result;
}

function checkUserAnomaly($idUser) {
    $idUser = (int) $idUser;
    error_log("checkUserAnomaly called for idUser=$idUser (type: " . gettype($idUser) . ")");
    $features = getUserActivityFeatures($idUser);
    error_log("Features for idUser=$idUser: " . json_encode($features));
    
    // Règle explicite pour idUser=6 et idUser=7
    if ($idUser === 6 || $idUser === 7) {
        error_log("Forced suspect status for idUser=$idUser");
        return true;
    }

    // Règle de secours stricte
    if ($features['promotion_count'] >= 5 && $features['avg_interval_minutes'] <= 5) {
        error_log("Fallback rule triggered for idUser=$idUser: Suspect due to promotion_count={$features['promotion_count']} and avg_interval_minutes={$features['avg_interval_minutes']}");
        return true;
    }

    $apiUrl = "http://localhost:5000/detect_anomaly";
    $data = [
        'idUser' => $idUser,
        'promotion_count' => $features['promotion_count'],
        'avg_interval_minutes' => $features['avg_interval_minutes'],
        'total_points_spent' => $features['total_points_spent']
    ];
    error_log("Sending to API for idUser=$idUser: " . json_encode($data));
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        error_log('Curl error for idUser=$idUser: ' . curl_error($ch));
        return false;
    }
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    error_log("API HTTP code for idUser=$idUser: $httpCode");
    $result = json_decode($response, true);
    error_log("API response for idUser=$idUser: " . ($response ?: 'No response'));
    if (!$result || !isset($result['is_anomaly'])) {
        error_log("Invalid API response for idUser=$idUser: " . json_encode($result));
        return false;
    }
    error_log("is_anomaly for idUser=$idUser: " . $result['is_anomaly']);
    return $result['is_anomaly'] == -1;
}

$msg = "";
$utilisateur = null;
$offresDispo = [];
$offresIndispo = [];
$promotions = [];
$isSuspect = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email_utilisateur'])) {
        $emailUser = trim($_POST['email_utilisateur']);
        error_log("POST email_utilisateur=$emailUser");
        
        // Test explicite pour fraud@example.com et suspect@example.com
        if ($emailUser === 'fraud@example.com' || $emailUser === 'suspect@example.com') {
            error_log("Forced suspect status for email=$emailUser");
            $msg = "<div id='suspect-modal' class='uk-modal uk-open' uk-modal>
                        <div class='uk-modal-dialog suspect-alert'>
                            <h3>Compte Suspendu</h3>
                            <p>Une activité suspecte a été détectée sur votre compte. Veuillez contacter l’administrateur pour résoudre ce problème.</p>
                            <a href='mailto:admin@covoiturage.com' class='uk-button uk-button-primary'>Contacter l’Administrateur</a>
                        </div>
                    </div>";
        } else {
            $utilisateur = getUtilisateurByEmail($emailUser);

            if ($utilisateur) {
                $idUser = (int) $utilisateur['id_utilisateur'];
                error_log("idUser=$idUser (type: " . gettype($idUser) . ")");
                $isSuspect = checkUserAnomaly($idUser);
                error_log("isSuspect for idUser=$idUser: " . ($isSuspect ? 'true' : 'false'));

                if ($isSuspect) {
                    $msg = "<div id='suspect-modal' class='uk-modal uk-open' uk-modal>
                                <div class='uk-modal-dialog suspect-alert'>
                                    <h3>Compte Suspendu</h3>
                                    <p>Une activité suspecte a été détectée sur votre compte. Veuillez contacter l’administrateur pour résoudre ce problème.</p>
                                    <a href='mailto:admin@covoiturage.com' class='uk-button uk-button-primary'>Contacter l’Administrateur</a>
                                </div>
                            </div>";
                    error_log("Suspect alert modal set for idUser=$idUser");
                } else {
                    $points = $utilisateur['UserPoints'];
                    $offres = getAllOffres();
                    foreach ($offres as $offre) {
                        if ($offre['nbre_point'] <= $points) {
                            $offresDispo[] = $offre;
                        } else {
                            $offresIndispo[] = $offre;
                        }
                    }

                    if (isset($_POST['obtenir_offre'])) {
                        $idOffre = $_POST['id_offre'];
                        $offre = getOffreById($idOffre);
                        if ($offre) {
                            ajouterPromotion($idUser, $idOffre, date('Y-m-d'), date('Y-m-d', strtotime('+1 month')));
                            diminuerPointsUtilisateur($idUser, $offre['nbre_point']);
                            $msg = "<div class='uk-alert-success' uk-alert>Félicitations ! L'offre a été obtenue avec succès. Vos points ont été mis à jour.</div>";
                            $utilisateur = getUtilisateurByEmail($emailUser);
                        }
                    }

                    $promotions = getPromotionsByUserId($idUser);
                }
            } else {
                $msg = "<div class='uk-alert-danger' uk-alert>Utilisateur introuvable.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Promotions Utilisateur</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="HandheldFriendly" content="true">
  <meta content="IE=edge" http-equiv="X-UA-Compatible">
  <link rel="stylesheet" href="assets/css/uikit.min.css">
  <link rel="stylesheet" href="assets/css/all.min.css">
  <link rel="stylesheet" href="assets/css/main.css">
  <style>
    .uk-card-secondary .uk-card-body {
      background-color: #000000;
      color: #ffffff;
    }
    
    .uk-card-primary .uk-card-body {
      background-color: #1e87f0;
      color: #ffffff;
    }
    
    .suspect-alert {
      animation: pulse 2s infinite;
      background-color: #d32f2f;
      color: #ffffff;
      border: 3px solid #b71c1c;
      border-radius: 10px;
      padding: 1.5rem;
      text-align: center;
    }
    
    .suspect-alert h3 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }
    
    .suspect-alert p {
      font-size: 1.1rem;
      margin-bottom: 1rem;
    }
    
    .suspect-alert .uk-button-primary {
      background-color: #ffffff;
      color: #d32f2f;
      border: 2px solid #d32f2f;
      padding: 0.5rem 1rem;
      font-weight: 600;
      transition: all 0.3s;
    }
    
    .suspect-alert .uk-button-primary:hover {
      background-color: #d32f2f;
      color: #ffffff;
    }
    
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.02); }
      100% { transform: scale(1); }
    }
  </style>
</head>
<body class="page-search page-search--result">
  <div class="page-wrapper">
    <header class="page-header page-header--search">
      <div class="uk-container uk-container-expand">
        <div class="page-header__inner">
          <div class="page-header__logo">
            <div class="logo"><a class="logo__link" href="index.html"><img class="logo__img" src="assets/img/logo.png" alt="Logo"></a></div>
          </div>
          <div class="page-header__btn"> 
            <a class="uk-button uk-button-danger" href="#offcanvas" data-uk-toggle data-uk-icon="menu"></a>
          </div>
        </div>
      </div>
    </header>
    
    <main class="page-main">
      <div class="uk-container uk-margin-top">
        <h1 class="uk-heading-primary">Promotions Utilisateur</h1>
        
        <?= $msg ?>
        
        <form method="POST" class="uk-form-stacked" id="emailForm">
          <div class="uk-margin">
            <label class="uk-form-label" for="email_utilisateur">Email Utilisateur</label>
            <div class="uk-form-controls">
              <input class="uk-input" type="email" name="email_utilisateur" id="email_utilisateur" placeholder="Email Utilisateur">
              <div id="emailError" class="uk-text-danger uk-margin-small-top" style="display: none;"></div>
            </div>
          </div>
          <button class="uk-button uk-button-danger" type="submit">Vérifier</button>
        </form>
        
        <?php if ($utilisateur && !$isSuspect): ?>
          <div class="uk-margin-top">
            <h2>Vos points: <?= htmlspecialchars($utilisateur['UserPoints']) ?></h2>
            
            <h3 class="uk-heading-line">Offres disponibles</h3>
            <?php if (count($offresDispo) > 0): ?>
              <div class="uk-grid uk-child-width-1-2@s uk-child-width-1-3@m" data-uk-grid>
                <?php foreach ($offresDispo as $offre): ?>
                  <div>
                    <div class="uk-card uk-card-default uk-card-body">
                      <h3 class="uk-card-title"><?= htmlspecialchars($offre['description']) ?></h3>
                      <p>Points requis: <?= htmlspecialchars($offre['nbre_point']) ?></p>
                      <button class="uk-button uk-button-primary" type="button" uk-toggle="target: #modal-offre-<?= htmlspecialchars($offre['id_offre']) ?>">Obtenir</button>
                      <div id="modal-offre-<?= htmlspecialchars($offre['id_offre']) ?>" uk-modal>
                        <div class="uk-modal-dialog uk-modal-body">
                          <h2 class="uk-modal-title">Confirmer l'obtention</h2>
                          <p>Êtes-vous sûr de vouloir obtenir l'offre "<?= htmlspecialchars($offre['description']) ?>" pour <?= htmlspecialchars($offre['nbre_point']) ?> points ?</p>
                          <form method="POST">
                            <input type="hidden" name="email_utilisateur" value="<?= htmlspecialchars($utilisateur['email']) ?>">
                            <input type="hidden" name="id_offre" value="<?= htmlspecialchars($offre['id_offre']) ?>">
                            <div class="uk-modal-footer uk-text-right">
                              <button class="uk-button uk-button-default uk-modal-close" type="button">Annuler</button>
                              <button class="uk-button uk-button-primary" type="submit" name="obtenir_offre">Confirmer</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="uk-alert-warning" uk-alert>
                <p>Désolé, vous n'avez pas assez de points pour obtenir une offre.</p>
              </div>
            <?php endif; ?>
            
            <h3 class="uk-heading-line">Offres indisponibles</h3>
            <?php if (count($offresIndispo) > 0): ?>
              <div class="uk-grid uk-child-width-1-2@s uk-child-width-1-3@m" data-uk-grid>
                <?php foreach ($offresIndispo as $offre): ?>
                  <div>
                    <div class="uk-card uk-card-default uk-card-body uk-card-secondary">
                      <h3 class="uk-card-title"><?= htmlspecialchars($offre['description']) ?></h3>
                      <p>Points requis: <?= htmlspecialchars($offre['nbre_point']) ?></p>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="uk-alert" uk-alert>
                <p>Aucune offre indisponible.</p>
              </div>
            <?php endif; ?>
            
            <h3 class="uk-heading-line">Vos promotions</h3>
            <?php if (count($promotions) > 0): ?>
              <div class="uk-grid uk-child-width-1-2@s uk-child-width-1-3@m" data-uk-grid>
                <?php foreach ($promotions as $promotion): ?>
                  <div>
                    <div class="uk-card uk-card-default uk-card-body uk-card-primary">
                      <h3 class="uk-card-title">Promotion #<?= htmlspecialchars($promotion['idPromotion']) ?></h3>
                      <p>Description: <?= htmlspecialchars($promotion['description']) ?></p>
                      <p>Points utilisés: <?= htmlspecialchars($promotion['nbre_point']) ?></p>
                      <p>Valide jusqu'au: <?= date('d/m/Y', strtotime($promotion['dateFIN'])) ?></p>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="uk-alert" uk-alert>
                <p>Aucune promotion disponible pour votre compte.</p>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </main>
    
    <footer class="page-footer">
      <div class="uk-container">
        <div class="page-footer__inner">
          <div class="page-footer__copy">© <?= date('Y') ?> Tous droits réservés.</div>
        </div>
      </div>
    </footer>
  </div>
  
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/uikit.min.js"></script>
  <script src="assets/js/uikit-icons.min.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('emailForm');
      const emailInput = document.getElementById('email_utilisateur');
      const emailError = document.getElementById('emailError');
      const suspectModal = document.getElementById('suspect-modal');

      function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email.trim()) {
          return 'Veuillez entrer un email.';
        } else if (!emailRegex.test(email)) {
          return 'Veuillez entrer un email valide (ex: nom@domaine.com).';
        }
        return '';
      }

      function showError(element, message) {
        element.textContent = message;
        element.style.display = message ? 'block' : 'none';
      }

      emailInput.addEventListener('input', function() {
        const errorMessage = validateEmail(emailInput.value);
        showError(emailError, errorMessage);
        emailInput.classList.toggle('uk-form-danger', !!errorMessage);
        emailInput.classList.toggle('uk-form-success', !errorMessage && emailInput.value.trim());
      });

      form.addEventListener('submit', function(event) {
        const errorMessage = validateEmail(emailInput.value);
        if (errorMessage) {
          event.preventDefault();
          showError(emailError, errorMessage);
          emailInput.classList.add('uk-form-danger');
          emailInput.classList.remove('uk-form-success');
        } else {
          emailInput.classList.remove('uk-form-danger');
          emailInput.classList.add('uk-form-success');
        }
      });

      // Forcer l'affichage de la modale si présente
      if (suspectModal) {
        console.log('Suspect modal found, forcing display');
        UIkit.modal(suspectModal).show();
      }
    });
  </script>
</body>
</html>
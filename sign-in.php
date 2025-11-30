<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" href="assets/css/sign-in.css">
  <link rel="stylesheet" href="https://pyscript.net/latest/pyscript.css" />
  <script src="https://pyscript.net/latest/pyscript.js" ></script>
  <style>
    body {
      background-image: url('assets/img/car_image.png');
      background-size: cover;
      background-repeat: no-repeat;
    }

    .btn {
      background-color: rgb(29, 194, 98);
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
      white-space: nowrap;
      text-decoration: none;
      display: inline-block;
      margin-top: 10px;
    }

    .btn.search-btn {
      background-color: rgb(207, 207, 207);
      color: black;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .login-container {
      max-width: 400px;
      margin: 100px auto;
      background-color: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .logo {
      text-align: center;
      margin-bottom: 20px;
    }

    .logo img {
      max-width: 180px;
    }

    h2 {
      text-align: center;
      margin-bottom: 10px;
    }

    .small-text {
      text-align: center;
      margin-bottom: 20px;
    }

    .social-btn {
      background: #f1f1f1;
      padding: 10px;
      border-radius: 6px;
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 10px;
      cursor: pointer;
      text-decoration: none;
      color: black;
    }

    .social-btn img {
      height: 24px;
      width: 24px;
    }

    .divider {
      text-align: center;
      margin: 15px 0;
      font-weight: bold;
      color: #888;
    }

    form input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }

    .password-section {
      display: flex;
      justify-content: flex-end;
      font-size: 14px;
      margin-bottom: 10px;
    }

    .password-section a {
      color: #007bff;
      text-decoration: none;
    }

    .password-section a:hover {
      text-decoration: underline;
    }

    .error-msg {
      color: red;
      font-weight: bold;
      text-align: center;
      margin-top: 10px;
    }

    .dashboard-link {
      text-align: center;
      margin-top: 15px;
    }
  </style>
  <script src="assets/js/utilisateur/sign-in.js"></script>
</head>
<body>

<div class="login-container">
  <div class="logo">
    <a class="logo__link" href="01_landing_page.php">
      <img class="logo__img" src="assets/img/logo.png" alt="GetRider">
    </a>
  </div>

  <h2>Log in</h2>
  <div class="small-text">
    Don’t have an account? <a href="sign-up.php">Sign up</a>
  </div>

  <div class="social-btn" onclick="startFaceRecognition()">
    <img src="assets/img/face-recognition.png" alt="face_rec" />
    Log in with Face
  </div>

  <?php
  require __DIR__ . "/vendor/autoload.php";

  include 'assets/php/utilisateur/connection.php';
  session_start();

  if (isset($_SESSION['user'])) {
      if ($_SESSION['type_utilisateur'] === "admin") {
          header("Location: dashboard/Dashboard.php");
          exit;
      } else {
          header("Location: 01_landing_page.php");
          exit;
      }
  }

  $client = new Google\Client();
  $client->setClientId("71052765968-dqugdcrqo51qag7evf41psc7t4jp227f.apps.googleusercontent.com");
  $client->setClientSecret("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");
  $client->setRedirectUri("http://localhost/carpooler%20integration/html/redirect.php");
  $client->addScope("email");
  $client->addScope("profile");

  $_SESSION['oauth_redirect'] = 'sign-in.php';

  $erreur = "";

  if (isset($_SESSION['google_user'])) {
      $email = $_SESSION['google_user']['email'];
      unset($_SESSION['google_user']); 

      try {
          $db = config::getConnexion();
          
          $query = $db->prepare("SELECT * FROM utilisateur WHERE email = :email");
          $query->execute(['email' => $email]);
          $user = $query->fetch();

          if ($user) {
              $_SESSION['user'] = $user;
              $_SESSION['prenom'] = $user['prenom'];
              $_SESSION['nom'] = $user['nom'];
              $_SESSION['type_utilisateur'] = $user['type_utilisateur'];

              if ($user["type_utilisateur"] === "admin") {
                  header("Location: dashboard/Dashboard.php");
                  exit;
              } else {
                  header("Location: 01_landing_page.php");
                  exit;
              }
          } else {
              header("Location: sign-up.php?error=Email not found. Please sign up.");
              exit;
          }
      } catch (Exception $e) {
          $erreur = "ERROR: " . $e->getMessage();
      }
  }

  // Handle manual login
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $email = isset($_POST["email"]) ? trim($_POST["email"]) : '';
      $pass = isset($_POST["pass"]) ? trim($_POST["pass"]) : '';

      try {
          $db = config::getConnexion();
          
          $query = $db->prepare("SELECT * FROM utilisateur WHERE email = :email");
          $query->execute(['email' => $email]);
          $user = $query->fetch();

          if ($user) {
              if ($user["mot_de_passe"] === null) {
                  $erreur = "This account was created with Google. Please use 'Log in with Google'.";
              } elseif ($user["mot_de_passe"] === $pass) {
                  $_SESSION['user'] = $user;
                  $_SESSION['prenom'] = $user['prenom'];
                  $_SESSION['nom'] = $user['nom'];
                  $_SESSION['type_utilisateur'] = $user['type_utilisateur'];

                  if ($user["type_utilisateur"] === "admin") {
                      header("Location: dashboard/Dashboard.php");
                      exit;
                  } else {
                      header("Location: 01_landing_page.php");
                      exit;
                  }
              } else {
                  $erreur = "Incorrect Password";
              }
          } else {
              $erreur = "Can't find your email";
          }
      } catch (Exception $e) {
          $erreur = "ERROR: " . $e->getMessage();
      }
  }
  ?>

  <a href="<?php echo $client->createAuthUrl(); ?>" class="social-btn">
    <img src="https://cdn-icons-png.flaticon.com/24/281/281764.png" alt="Google" />
    Log in with Google
  </a>

  <div class="divider">OR</div>

  <form action="" method="POST" name="sign-in">
    <input type="email" placeholder="Your email" id="email" name="email"  />
    <input type="password" placeholder="Your password" id="pass" name="pass"  />
    <div class="password-section">
      <a href="forgot-password.php">Forgot your password</a>
    </div>
    <button class="btn" type="submit">Sign in</button>
  </form>

  <?php
  if (!empty($erreur)) {
      echo "<p class='error-msg'>$erreur</p>";
  }
  ?>
</div>
<script>
function startFaceRecognition() {
    const streamWindow = window.open('http://localhost:5000/', 'FaceRecognition', 'width=700,height=600');
    if (streamWindow) {
        window.addEventListener('message', (event) => {
            if (event.origin !== "http://localhost:5000") return;
            
            console.log('Received message from popup:', event.data);
            if (event.data.match === true) {
                console.log('Face detected! User ID:', event.data.match_id);
                fetch('face_rec/authenticate_face.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'user_id=' + encodeURIComponent(event.data.match_id)
                })
                .then(response => response.json())
                .then(result => {
                    console.log('Authentication result:', result);
                    if (result.success) {
                        // Reset the match state on the server after successful authentication
                        fetch('http://localhost:5000/reset_match')
                            .then(() => {
                                window.location.href = result.redirect || '01_landing_page.php';
                            })
                            .catch(error => {
                                console.error('Error resetting match state:', error);
                                window.location.href = result.redirect || '01_landing_page.php';
                            });
                    } else {
                        alert('Authentication failed: ' + (result.error || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error during authentication:', error);
                    alert('Error during authentication: ' + error.message);
                });
            } else {
                console.log('No face match detected');
                setTimeout(() => {
                    if (streamWindow && !streamWindow.closed) {
                        streamWindow.close();
                    }
                    window.location.href = 'sign-up.php?error=' + encodeURIComponent('No matching user found');
                }, 3000); 
            }
        }, { once: true }); 
    } else {
        alert('Please allow pop-ups to use face recognition.');
    }
}
</script>
</body>
</html>
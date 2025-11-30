<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" href="assets/css/sign-in.css">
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
  <form action="/video" target="_blank">   
  <div class="social-btn">
    <img src="https://cdn-icons-png.flaticon.com/24/124/124010.png" alt="Face_Recognition" />
    Log in with Face
  </div>
  </form>
  <?php
  require __DIR__ . "../vendor/autoload.php";

  include '../assets/php/utilisateur/connection.php';
  session_start();

  // Check if the user is already logged in
  if (isset($_SESSION['user'])) {
      if ($_SESSION['type_utilisateur'] === "admin") {
          header("Location: ../dashboard/Dashboard.php");
          exit;
      } else {
          header("Location: ../01_landing_page.php");
          exit;
      }
  }

  // Initialize Google Client
  $client = new Google\Client();
  $client->setClientId("1059763160020-qd5q1it0md1m300pugjo9qia7l4pg7hb.apps.googleusercontent.com");
  $client->setClientSecret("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");
  $client->setRedirectUri("http://localhost/Carpooler/html/redirect.php");
  $client->addScope("email");
  $client->addScope("profile");

  // Store the redirect destination
  $_SESSION['oauth_redirect'] = 'sign-in.php';

  $erreur = "";

  // If user info is in session (set by redirect.php), check the database
  if (isset($_SESSION['google_user'])) {
      $email = $_SESSION['google_user']['email'];
      unset($_SESSION['google_user']); 

      try {
          $db = config::getConnexion();
          
          $query = $db->prepare("SELECT * FROM utilisateur WHERE email = :email");
          $query->execute(['email' => $email]);
          $user = $query->fetch();

          if ($user) {
              // User found, log them in
              $_SESSION['user'] = $user;
              $_SESSION['prenom'] = $user['prenom'];
              $_SESSION['nom'] = $user['nom'];
              $_SESSION['type_utilisateur'] = $user['type_utilisateur'];

              if ($user["type_utilisateur"] === "admin") {
                  header("Location: ../dashboard/Dashboard.php");
                  exit;
              } else {
                  header("Location: ../01_landing_page.php");
                  exit;
              }
          } else {
              // User not found, redirect to sign-up with an error message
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
                      header("Location: ../dashboard/Dashboard.php");
                      exit;
                  } else {
                      header("Location: ../01_landing_page.php");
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

</body>
</html>
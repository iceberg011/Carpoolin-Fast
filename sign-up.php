<?php
require __DIR__ . "/vendor/autoload.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;


$client = new Google\Client();
$client->setClientId("71052765968-dqugdcrqo51qag7evf41psc7t4jp227f.apps.googleusercontent.com");
$client->setClientSecret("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");
$client->setRedirectUri("http://localhost/carpooler%20integration/html/redirect.php");
$client->addScope("email");
$client->addScope("profile");

$url = $client->createAuthUrl();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <title>Create an Account</title>
  <link rel="stylesheet" href="assets/css/sign-up.css">
  <style>
    .left-side { background-image: url('assets/img/car_image.png'); }
    .eeet { width: 100%; }
    .error-msg {
        color: red;
        font-weight: bold;
        text-align: center;
        margin-bottom: 15px;
    }
  </style>
  <script src="assets/js/utilisateur/sign-up.js"></script>
</head>
<body>
  
  <div class="left-side"></div>

  <div class="right-side">
    <div class="top-right">
      <a href="sign-in.php">Log in instead</a>
    </div>

    <h2>Create an account</h2>

    <?php
    if (isset($_GET['error'])) {
        echo "<p class='error-msg'>" . htmlspecialchars($_GET['error']) . "</p>";
    }
    ?>

    <form id="sign_up" action="assets/php/utilisateur/ajoutemail.php" method="POST" onsubmit="return verif()" name="f">
      <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
      <div style="display: flex; gap: 10px;">
        <div class="eee">
          <label for="name">First Name</label>
          <input type="text" placeholder="First name" id="name" name="name" />
        </div>
        <div class="eee">
          <label for="last">Last Name</label>
          <input type="text" placeholder="Last name" id="last" name="last" />
        </div>
      </div>
      <div class="eeet">
        <label for="email">Email</label>
        <input type="text" placeholder="Email" id="email" name="email" />
      </div>
      <div class="eeet">
        <label for="phone">Phone Number</label>
        <input type="text" placeholder="Phone Number" id="phone" name="phone" />
      </div>
      <div class="eeet">
        <label for="password">Password</label>
        <input type="password" placeholder="Password" id="pass" name="password" />
      </div>
      <div class="eeet">
        <label for="cpass">Confirm Password</label>
        <input type="password" placeholder="Confirm your password" id="cpass" name="cpass" />
      </div>
      <div class="checkbox">
        <input type="checkbox" id="rule" name="rule" >
        By creating an account, I agree to our <a href="#">Terms of use</a> and <a href="#">Privacy Policy</a>
      </div>
      <input type="submit" id="b" class="btn" value="Create an account">
      <div class="divider">OR</div>
      <a href="<?php echo $url; ?>" class="google-btn">
        <img src="https://cdn-icons-png.flaticon.com/24/281/281764.png" alt="Google" width="16" />
        Continue with Google
      </a>
      <a href="face_rec/register-face.php" class="google-btn">
        <img src="assets/img/face-recognition.png" alt="face_recognition" width="16" />
        Continue with face
      </a>
    </form>
  </div>
</body>
</html>
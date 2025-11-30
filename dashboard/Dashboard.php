<?php
session_start();

// Generate CSRF token for form security
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include "assets/php/utilisateur/controller/utilisateurP.php";
include "assets/php/utilisateur/model/utilisateur.php";

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Log errors to a file
ini_set('log_errors', 1);
ini_set('error_log', '../error_log.txt');

$user = $_SESSION['user'] ?? [];

if (empty($user)) {
    echo "<p style='color:red;'>Session user not found. Please log in.</p>";
    exit();
}

$user = $_SESSION['user'] ?? [];

$prenom = $user['prenom'] ?? '';
$nom = $user['nom'] ?? '';
$email = $user['email'] ?? '';
$phone = $user['telephone'] ?? '';
$type = $user['type_utilisateur'] ?? '';
$password = $user['mot_de_passe'] ?? '';
$date = $user['date_inscription'] ?? '';
$avatar = $user['profile_image'] ?? '/../assets/img/Profile/default.jpg';

$pc = new utilisateurP();

if (isset($_GET['id'])) {
    $p = $pc->getuser($_GET['id']);
    if ($p) {
        $_SESSION['user'] = [
            'id_utilisateur' => $p['id_utilisateur'],
            'nom' => $p['nom'],
            'prenom' => $p['prenom'],
            'email' => $p['email'],
            'mot_de_passe' => $p['mot_de_passe'],
            'telephone' => $p['telephone'],
            'type_utilisateur' => $p['type_utilisateur'],
            'date_inscription' => $p['date_inscription'],
            'profile_image' => $p['profile_image'] ?? '/../assets/img/Profile/default.jpg'
        ];
        $avatar = $p['profile_image'] ?? '/../assets/img/Profile/default.jpg';
        error_log("User fetched by ID {$_GET['id']}: " . print_r($p, true));
    } else {
        error_log("User not found for ID: {$_GET['id']}");
        $p = $user;
        echo "<p style='color:orange;'>User not found in database. Using session data.</p>";
    }
} else {
    $p = $user;
}

// Handle password update
if (isset($_POST['submit'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo "<p style='color:red;'>Invalid CSRF token.</p>";
        exit();
    }

    $last = $_POST["last_pass"] ?? '';
    $new = $_POST["new"] ?? '';
    $conf = $_POST["conf"] ?? '';

    if (empty($last) || empty($new) || empty($conf)) {
        echo "<p style='color:red;'>All fields are required.</p>";
    } elseif ($last !== $p['mot_de_passe']) {
        echo "<p style='color:red;'>Old password is incorrect.</p>";
    } elseif ($new !== $conf) {
        echo "<p style='color:red;'>New passwords do not match.</p>";
    } else {
        $updatedUser = new utilisateur($new); 
        $result = $pc->modifier_pass($p['id_utilisateur'], $updatedUser);

        if ($result) {
            $_SESSION['user']['mot_de_passe'] = $new;
            echo "<p style='color:green;'>Password updated successfully.</p>";
    
        } else {
            echo "<p style='color:red;'>Failed to update password.</p>";
        }
    }
}


$profilePath = __DIR__ . '/profile.php';
$privacyPath = __DIR__ . '/privacy.php';
$logoPath = __DIR__ . '/assets/img/logo.png';
$defaultAvatarPath = __DIR__ . '/assets/img/profile/default.jpg';

if (!file_exists($profilePath)) {
    error_log("profile.php not found at: $profilePath");
}
if (!file_exists($privacyPath)) {
    error_log("privacy.php not found at: $privacyPath");
}
if (!file_exists($logoPath)) {
    error_log("logo.png not found at: $logoPath");
}
if (!file_exists($defaultAvatarPath)) {
    error_log("default.jpg not found at: $defaultAvatarPath");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tableau de Bord</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <style>
    /* Your existing CSS remains unchanged */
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
      --sidebar-bg: linear-gradient(186deg, var(--secondary-color) 15%, #1a1a1a 100%);
      --sidebar-text: #e0e0e0;
      --sidebar-hover: rgba(255, 255, 255, 0.08);
      --sidebar-active: rgba(76, 175, 80, 0.2);
      --shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      --border-radius: 12px;
      --transition-speed: 0.3s;
      --iframe-header-height: 60px;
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
      --sidebar-bg: linear-gradient(186deg, #1a1a1a 15%, #121212 100%);
      --sidebar-text: #e0e0e0;
      --sidebar-hover: rgba(255, 255, 255, 0.1);
      --sidebar-active: rgba(76, 175, 80, 0.3);
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      transition: background-color var(--transition-speed), color var(--transition-speed);
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--light-color);
      color: var(--text-primary);
      line-height: 1.65;
      -webkit-font-smoothing: antialiased;
      text-rendering: optimizeLegibility;
    }

    .sidebar {
      position: fixed;
      top: 20px;
      left: 20px;
      width: 260px;
      height: calc(100vh - 40px);
      background: var(--sidebar-bg);
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      padding: 24px 16px;
      display: flex;
      flex-direction: column;
      z-index: 100;
      border: 1px solid rgba(0,0,0,0.1);
      justify-content: space-between;
    }

    .sidebar-header {
      text-align: center;
      margin-bottom: 24px;
      padding-bottom: 16px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-header img {
      max-width: 80%;
      height: auto;
      filter: brightness(0.9);
      margin-left: -40px;
    }

    .nav-list {
      list-style: none;
      flex-grow: 1;
      overflow-y: auto;
    }

    .nav-list li a {
      display: flex;
      align-items: center;
      color: var(--sidebar-text);
      font-size: 14px;
      padding: 12px 16px;
      border-radius: 8px;
      font-weight: 500;
      text-decoration: none;
      margin-bottom: 4px;
      transition: all 0.2s ease;
    }

    .nav-list li a .icon {
      margin-right: 14px;
      font-size: 16px;
      color: var(--accent-color);
    }

    .nav-list li a.active {
      background-color: var(--sidebar-active);
      color: white;
      font-weight: 600;
    }

    .nav-list li a:hover:not(.active) {
      background-color: var(--sidebar-hover);
      color: white;
    }

    .main-content {
      margin-left: 290px;
      padding: 32px;
      transition: margin-left var(--transition-speed);
    }

    .iframe-wrapper {
      width: 100%;
      height: calc(100vh - var(--iframe-header-height));
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      animation: fadeIn 0.4s ease;
      position: relative;
      border: 1px solid rgba(0,0,0,0.05);
    }

    .iframe-header {
      background: white;
      padding: 16px 24px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .iframe-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--secondary-color);
    }

    .iframe-header .icon {
      color: var(--accent-color);
      font-size: 1.2rem;
    }

    .iframe-container {
      width: 100%;
      height: 100%;
      border: none;
      background: white;
    }

    .theme-toggle {
      margin-top: auto;
      background-color: var(--sidebar-hover);
      padding: 12px 16px;
      border-radius: 10px;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 14px;
      color: var(--sidebar-text);
      transition: all 0.2s ease;
    }

    .theme-toggle:hover {
      background-color: var(--sidebar-active);
    }

    .theme-toggle .toggle-switch {
      width: 48px;
      height: 24px;
      background-color: rgba(255,255,255,0.2);
      border-radius: 12px;
      position: relative;
    }

    .theme-toggle .toggle-switch::before {
      content: '';
      position: absolute;
      top: 2px;
      left: 2px;
      width: 20px;
      height: 20px;
      background-color: white;
      border-radius: 50%;
      transition: transform 0.3s ease;
    }

    [data-theme="dark"] .theme-toggle .toggle-switch::before {
      transform: translateX(24px);
    }

    [data-theme="dark"] .iframe-wrapper,
    [data-theme="dark"] .iframe-header,
    [data-theme="dark"] .iframe-container {
      background-color: var(--secondary-color);
      border-color: rgba(255,255,255,0.1);
    }

    [data-theme="dark"] .iframe-header {
      border-bottom-color: rgba(255,255,255,0.1);
    }

    [data-theme="dark"] .iframe-header h2 {
      color: white;
    }

    .go-pro {
      padding: 16px;
      background-color: var(--sidebar-hover);
      border-radius: var(--border-radius);
      display: flex;
      align-items: center;
      gap: 12px;
      color: var(--sidebar-text);
    }

    .go-pro img {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      border: 2px solid var(--accent-color);
    }

    .go-pro .user-info {
      flex: 1;
    }

    .go-pro .user-name {
      font-weight: 600;
      font-size: 14px;
    }

    .go-pro .user-type {
      font-size: 12px;
      color: var(--text-secondary);
    }

    .go-pro a {
      text-decoration: none;
      color: var(--accent-color);
      font-size: 12px;
      font-weight: 500;
    }

    .hidden {
      display: none;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 992px) {
      .sidebar {
        transform: translateX(-100%);
        width: 260px;
        left: 0;
        top: 0;
        height: 100vh;
        border-radius: 0;
        z-index: 1000;
      }

      .sidebar.active {
        transform: translateX(0);
      }

      .main-content {
        margin-left: 0;
        padding: 24px;
      }

      .menu-toggle {
        position: fixed;
        top: 20px;
        left: 20px;
        font-size: 24px;
        color: var(--text-primary);
        z-index: 900;
        cursor: pointer;
        background-color: white;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        box-shadow: var(--shadow);
      }

      [data-theme="dark"] .menu-toggle {
        background-color: var(--secondary-color);
      }
    }

    /* Profile Form Styles */
    .profile-form {
      padding: 20px;
      background: var(--light-color);
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    label {
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 6px;
      color: var(--text-primary);
    }

    input[type="password"] {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid var(--input-border, #d1d5db);
      font-size: 14px;
      background: var(--input-bg, white);
      color: var(--text-primary);
    }

    .pos {
      margin-top: 20px;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    .btn {
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: 500;
      cursor: pointer;
      border: none;
      font-size: 14px;
    }

    .btn-secondary {
      background-color: var(--secondary-bg, #e5e7eb);
      color: var(--secondary-text, #374151);
    }

    .btn-primary {
      background-color: var(--accent-color);
      color: white;
    }

    .error {
      color: red;
      font-size: 12px;
      margin-top: 5px;
    }

    [data-theme="dark"] .profile-form {
      background: var(--secondary-color);
    }

    [data-theme="dark"] input[type="password"] {
      background: var(--input-bg, #374151);
      border-color: var(--input-border, #6b7280);
      color: var(--text-primary);
    }
  </style>
</head>
<body>
  <nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <img src="assets/img/logo.png" alt="Company Logo">
    </div>
    <ul class="nav-list">
      <li><a href="#" class="active" onclick="showIframe('dashboard', event)"><span class="icon"><i class="fas fa-home"></i></span> Dashboard</a></li>
      <li><a href="#" onclick="showIframe('tables', event)"><span class="icon"><i class="fas fa-table"></i></span> User</a></li>
      <li><a href="#" onclick="showIframe('paths', event)"><span class="icon"><i class="fas fa-credit-card"></i></span> Paths</a></li>
      <li><a href="#" onclick="showIframe('cars', event)"><span class="icon"><i class="fas fa-credit-card"></i></span> Cars</a></li>
      <li><a href="#" onclick="showIframe('reservation', event)"><span class="icon"><i class="fas fa-credit-card"></i></span> Reservation</a></li>
      <li><a href="#" onclick="showIframe('notifications', event)"><span class="icon"><i class="fas fa-bell"></i></span> Notifications</a></li>
      <li><a href="#" onclick="showIframe('offre', event)"><span class="icon"><i class="fas fa-bell-offre"></i></span> Offre</a></li>
      <li><a href="#" onclick="showIframe('partenaire', event)"><span class="icon"><i class="fas fa-bell-partenaire"></i></span> Partenaire</a></li>
      <li><a href="#" onclick="showIframe('rtl', event)"><span class="icon"><i class="fas fa-language"></i></span> RTL</a></li>
    </ul>
    <div class="go-pro">
      <img src="<?php echo htmlspecialchars($avatar); ?>" alt="User">
      <div class="user-info">
        <div class="user-name"><?php echo htmlspecialchars($prenom . " " . $nom); ?></div>
        <div class="user-type"><?php echo htmlspecialchars($type); ?></div>
        <a href="../01_landing_page.php">Back to site</a>
      </div>
    </div>
    <div class="theme-toggle">
      <span>Dark/Light</span>
      <div class="toggle-switch"></div>
    </div>
  </nav>

  <section class="main-content">
    <div class="iframe-wrapper">
      <div class="iframe-header">
        <span class="icon"><i class="fas fa-home"></i></span>
        <h2>Dashboard</h2>
      </div>
      <iframe id="dashboard-frame" src="main.php" class="iframe-container"></iframe>
    </div>

    <div class="iframe-wrapper hidden">
      <div class="iframe-header">
        <span class="icon"><i class="fas fa-table"></i></span>
        <h2>User</h2>
      </div>
      <iframe id="tables-frame" src="assets/php/utilisateur/vue/listeutilisateur.php" class="iframe-container"></iframe>
    </div>

    <div class="iframe-wrapper hidden">
      <div class="iframe-header">
        <span class="icon"><i class="fas fa-credit-card"></i></span>
        <h2>Paths</h2>
      </div>
      <iframe id="paths-frame" src="assets/php/trajet/View/list.php" class="iframe-container"></iframe>
    </div>

    <div class="iframe-wrapper hidden">
      <div class="iframe-header">
        <span class="icon"><i class="fas fa-credit-card"></i></span>
        <h2>Cars</h2>
      </div>
      <iframe id="cars-frame" src="assets/php/trajet/View/listVehicules.php" class="iframe-container"></iframe>
    </div>

    <div class="iframe-wrapper hidden">
      <div class="iframe-header">
        <span class="icon"><i class="fas fa-credit-card"></i></span>
        <h2>Reservation</h2>
      </div>
      <iframe id="reservation-frame" src="assets/php/trajet/View/reservation.php" class="iframe-container"></iframe>
    </div>

    <div class="iframe-wrapper hidden">
      <div class="iframe-header">
        <span class="icon"><i class="fas fa-credit-card"></i></span>
        <h2>Offre</h2>
      </div>
      <iframe id="offre-frame" src="assets/php/offre/Vue/ListeOffres.php" class="iframe-container"></iframe>
    </div>

    <div class="iframe-wrapper hidden">
      <div class="iframe-header">
        <span class="icon"><i class="fas fa-credit-card"></i></span>
        <h2>Partenaire</h2>
      </div>
      <iframe id="partenaire-frame" src="assets/php/offre/Vue/ListePartenaires.php" class="iframe-container"></iframe>
    </div>

    <div class="iframe-wrapper hidden">
      <div class="iframe-header">
        <span class="icon"><i class="fas fa-language"></i></span>
        <h2>RTL</h2>
      </div>
      <iframe id="rtl-frame" src="assets/php/messagerie/View/Rtl.php" class="iframe-container"></iframe>
    </div>

    <div class="iframe-wrapper hidden">
      <div class="iframe-header">
        <span class="icon"><i class="fas fa-bell"></i></span>
        <h2>Notifications</h2>
      </div>
      <iframe id="notifications-frame" src="assets/php/reclamation/vue/notifications.php" class="iframe-container"></iframe>
    </div>

    
  </section>

  <script>
    function showIframe(id) {
      document.querySelectorAll('.iframe-wrapper').forEach(iframe => {
        iframe.classList.add('hidden');
      });
      document.getElementById(id + '-frame')?.parentElement.classList.remove('hidden') || 
      document.querySelector(`.iframe-wrapper [data-section="${id}"]`)?.parentElement.classList.remove('hidden');

      document.querySelectorAll('.nav-list a').forEach(link => {
        link.classList.remove('active');
      });
      document.querySelector(`.nav-list a[onclick*="${id}"]`).classList.add('active');
    }

    document.addEventListener('DOMContentLoaded', () => {
      const themeToggle = document.querySelector('.theme-toggle');
      const html = document.documentElement;

      const savedTheme = localStorage.getItem('theme') || 'light';
      html.setAttribute('data-theme', savedTheme);

      themeToggle.addEventListener('click', () => {
        const isDark = html.getAttribute('data-theme') === 'dark';
        const newTheme = isDark ? 'light' : 'dark';
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);

        document.querySelectorAll('iframe').forEach(iframe => {
          try {
            iframe.contentWindow.postMessage({ theme: newTheme }, '*');
          } catch (e) {
            console.error('Failed to send theme to iframe:', e);
          }
        });
      });

      const menuToggle = document.querySelector('.menu-toggle');
      const sidebar = document.querySelector('.sidebar');
      if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', () => {
          sidebar.classList.toggle('active');
        });
      }

      showIframe('profile'); // Default to profile on load

      // Profile form validation
      const form = document.getElementById('profile-form');

      form.addEventListener('submit', function (event) {
        if (!verif()) {
          event.preventDefault();
        }
      });

      document.getElementById('last_pass').addEventListener('keyup', function () {
        verifierChampTexte('last_pass');
      });

      document.getElementById('new').addEventListener('keyup', function () {
        verifierChampTexte('new');
      });

      document.getElementById('conf').addEventListener('keyup', function () {
        verifierPass('conf');
      });

      function verif() {
        let isValid = true;

        document.querySelectorAll('.error').forEach(el => el.remove());

        if (!verifierChampTexte('last_pass')) isValid = false;
        if (!verifierChampTexte('new')) isValid = false;
        if (!verifierPass('conf')) isValid = false;

        return isValid;
      }

      function verifierChampTexte(inputId) {
        let input = document.getElementById(inputId);
        let value = input.value.trim();
        if (value.length === 0) {
          showError(inputId, 'This field is required.');
          return false;
        } else {
          removeMessage(inputId);
          return true;
        }
      }

      function verifierPass(inputId) {
        let input = document.getElementById(inputId);
        let newPass = document.getElementById('new').value.trim();
        let confPass = input.value.trim();
        if (confPass.length === 0) {
          showError(inputId, 'This field is required.');
          return false;
        } else if (confPass !== newPass) {
          showError(inputId, 'Passwords do not match.');
          return false;
        } else {
          removeMessage(inputId);
          return true;
        }
      }

      function showError(inputId, message) {
        let input = document.getElementById(inputId);
        removeMessage(inputId);
        let errorElement = document.createElement('div');
        errorElement.className = 'error';
        errorElement.textContent = message;
        input.parentNode.appendChild(errorElement);
      }

      function removeMessage(inputId) {
        let parent = document.getElementById(inputId).parentNode;
        let oldMessages = parent.querySelectorAll('.error');
        oldMessages.forEach(el => el.remove());
      }

      window.addEventListener('message', (event) => {
        if (event.data.theme) {
          html.setAttribute('data-theme', event.data.theme);
          localStorage.setItem('theme', event.data.theme);
        }
      });
    });
  </script>
</body>
</html>
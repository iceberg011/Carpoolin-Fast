<?php
session_start();

require "dashboard/assets/php/utilisateur/controller/utilisateurP.php";
require "dashboard/assets/php/utilisateur/model/utilisateur.php";

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Log errors to a file
ini_set('log_errors', 1);
ini_set('error_log', '../error_log.txt');

$user = $_SESSION['user'] ?? [];

$prenom = $user['prenom'] ?? '';
$nom = $user['nom'] ?? '';
$email = $user['email'] ?? '';
$phone = $user['telephone'] ?? '';
$type = $user['type_utilisateur'] ?? '';
$password = $user['mot_de_passe'] ?? '';
$date = $user['date_inscription'] ?? '';
$avatar = $user['profile_image'] ?? 'assets/img/profile/default.jpg';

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
            'profile_image' => $p['profile_image'] ?? 'assets/img/profile/default.jpg'
        ];
        $avatar = $p['profile_image'] ?? 'assets/img/profile/default.jpg';
        error_log("User fetched by ID {$_GET['id']}: " . print_r($p, true));
    } else {
        error_log("User not found for ID: {$_GET['id']}");
        echo "<p style='color:red;'>Utilisateur non trouvé.</p>";
    }
}

// Check if iframe source files exist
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
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600&display=swap"/>
  <style>
    :root {
      --primary-color: #2e7d32;
      --primary-hover: #1b5e20;
      --secondary-color: #212121;
      --accent-color: #4caf50;
      --accent-hover: #388e3c;
      --light-color: #f8f9fc;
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
      --text-primary: #f8f4f6;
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
      background: var(--light-color);
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      animation: fadeIn 0.4s ease;
      position: relative;
      border: 1px solid rgba(0,0,0,0.05);
    }

    .iframe-container {
      width: 100%;
      height: 100%;
      border: none;
      background: var(--light-color);
    }

    [data-theme="dark"] .iframe-wrapper,
    [data-theme="dark"] .iframe-container {
      background-color: var(--secondary-color);
      border-color: rgba(255,255,255,0.1);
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

    .menu-toggle {
      position: fixed;
      top: 20px;
      left: 20px;
      font-size: 24px;
      color: var(--text-primary);
      z-index: 900;
      cursor: pointer;
      background-color: var(--light-color);
      width: 40px;
      height: 40px;
      display: none;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      box-shadow: var(--shadow);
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
        display: flex;
      }

      [data-theme="dark"] .menu-toggle {
        background-color: var(--secondary-color);
      }
    }
  </style>
</head>
<body>

  <nav class="sidebar">
    <div class="sidebar-header">
      <img src="assets/img/logo.png" alt="Logo">
    </div>
    <ul class="nav-list">
      <li><a href="#" class="active" onclick="showIframe('profile')"><span class="icon">👤</span>Account</a></li>
      <li><a href="#" onclick="showIframe('billing')"><span class="icon">🔒</span>Privacy</a></li>
    </ul>
    <div class="go-pro">
      <img src="<?php echo htmlspecialchars($avatar); ?>" alt="User">
      <div class="user-info">
        <div class="user-name"><?php echo htmlspecialchars($prenom . " " . $nom); ?></div>
        <div class="user-type"><?php echo htmlspecialchars($type); ?></div>
        <a href="01_landing_page.php">Back to site</a>
      </div>
    </div>
    <div class="theme-toggle">
      <span>Dark/Light</span>
      <div class="toggle-switch"></div>
    </div>
  </nav>

  <main class="main-content">
    <div class="iframe-wrapper">
      <iframe id="profile-frame" src="profile.php?id=<?php echo htmlspecialchars($_GET['id'] ?? ''); ?>" class="iframe-container"></iframe>
    </div>
    <div class="iframe-wrapper hidden">
      <iframe id="billing-frame" src="privacy.php?id=<?php echo htmlspecialchars($_GET['id'] ?? ''); ?>" class="iframe-container"></iframe>
    </div>
  </main>

  <script>
    function showIframe(id) {
      document.querySelectorAll('.iframe-wrapper').forEach(iframe => {
        iframe.classList.add('hidden');
      });
      document.getElementById(id + '-frame').parentElement.classList.remove('hidden');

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

      showIframe('profile');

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
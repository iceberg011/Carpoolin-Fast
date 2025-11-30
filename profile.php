<?php
session_start();
include "../html/dashboard/assets/php/utilisateur/controller/utilisateurP.php";
include "../html/dashboard/assets/php/utilisateur/model/utilisateur.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('log_errors', 1);
ini_set('error_log', '../error_log.txt');

ob_start();

$userr = $_SESSION['user'] ?? [];
$id = $userr['id_utilisateur'] ?? '';
$pc = new utilisateurP();

if (isset($id)) {
    $p = $pc->getuser($id);

    if ($p) {
        $_SESSION['user'] = [
            'id_utilisateur' => $p['id_utilisateur'],
            'nom' => $p['nom'],
            'prenom' => $p['prenom'],
            'email' => $p['email'],
            'mot_de_passe' => $p['mot_de_passe'],
            'telephone' => $p['telephone'],
            'type_utilisateur' => $p['type_utilisateur'],
            'date_birth' => $p['date_birth'],
            'profile_image' => $p['profile_image'] ?? 'default.jpg',
            'banner_image' => $p['banner_image'] ?? 'Default.jpg'
        ];

        $prenom = $p['prenom'] ?? '';
        $nom = $p['nom'] ?? '';
        $email = $p['email'] ?? '';
        $mdp = $p['mot_de_passe'] ?? '';
        $phone = $p['telephone'] ?? '';
        $type = $p['type_utilisateur'] ?? '';
        $birth = $p['date_birth'] ?? '';
        $avatar = $p['profile_image'] ?? 'default.jpg';
        $banner = $p['banner_image'] ?? 'default.jpg';

        // Log the fetched image paths
        error_log("Fetched profile_image: $avatar");
        error_log("Fetched banner_image: $banner");

        // Check if image files exist
        if ($avatar !== 'default.jpg' && !file_exists($avatar)) {
            error_log("Avatar image not found at path: $avatar");
            $avatar = 'default.jpg';
        }
        if ($banner !== 'default.jpg' && !file_exists($banner)) {
            error_log("Banner image not found at path: $banner");
            $banner = 'default.jpg';
        }

        if (isset($_POST['submit'])) {
            $avatarPath = $avatar;
            $bannerPath = $banner;

            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'svg'];
                $fileExt = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                
                if (in_array($fileExt, $allowed) && $_FILES['avatar']['size'] <= 10 * 1024 * 1024) {
                    $avatarName = uniqid() . '.' . $fileExt;
                    $avatarPath = 'assets/img/profile/' . $avatarName;
                    if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarPath)) {
                        echo "<p style='color:red;'>Erreur lors de l'upload de l'avatar.</p>";
                    } else {
                        error_log("Avatar uploaded successfully to $avatarPath");
                    }
                } else {
                    echo "<p style='color:red;'>Format ou taille de l'avatar non valide.</p>";
                }
            }

            if (isset($_FILES['banner']) && $_FILES['banner']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'svg'];
                $fileExt = strtolower(pathinfo($_FILES['banner']['name'], PATHINFO_EXTENSION));
                
                if (in_array($fileExt, $allowed) && $_FILES['banner']['size'] <= 10 * 1024 * 1024) {
                    $bannerName = uniqid() . '.' . $fileExt;
                    $bannerPath = 'assets/img/banner/' . $bannerName;
                    if (!move_uploaded_file($_FILES['banner']['tmp_name'], $bannerPath)) {
                        echo "<p style='color:red;'>Erreur lors de l'upload de la bannière.</p>";
                    } else {
                        error_log("Banner uploaded successfully to $bannerPath");
                    }
                } else {
                    echo "<p style='color:red;'>Format ou taille de la bannière non valide.</p>";
                }
            }

            $user = new utilisateur(
                $_POST["nom"],
                $_POST["prenom"],
                $_POST["email"],
                $_POST["mdp"],
                $_POST["phone"],
                "",
                $type,
                $_POST["date_birth"],
                $avatarPath,
                $bannerPath
            );

            try {
                $result = $pc->modifier_info_front($id, $user);
                if ($result) {
                    error_log("Database updated successfully via modifier_info_front for user ID: $id");
                } else {
                    error_log("modifier_info_front returned false for user ID: $id");
                    try {
                        $db = new PDO("mysql:host=localhost;dbname=couvoiturage", "root", "");
                        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        $sql = "UPDATE utilisateur SET nom = ?, prenom = ?, email = ?, mot_de_passe = ?, telephone = ?, type_utilisateur = ?, date_birth = ?, profile_image = ?, banner_image = ? WHERE id_utilisateur = ?";
                        $stmt = $db->prepare($sql);
                        $stmt->execute([
                            $_POST["nom"],
                            $_POST["prenom"],
                            $_POST["email"],
                            $_POST["mdp"],
                            $_POST["phone"],
                            $type,
                            $_POST["date_birth"],
                            $avatarPath,
                            $bannerPath,
                            $id
                        ]);
                    } catch (PDOException $e) {
                        echo "<p style='color:red;'>Erreur lors de la mise à jour directe: " . $e->getMessage() . "</p>";
                    }
                }

                $p = $pc->getuser($id);
                if ($p) {
                    $_SESSION['user'] = [
                        'id_utilisateur' => $p['id_utilisateur'],
                        'nom' => $p['nom'],
                        'prenom' => $p['prenom'],
                        'email' => $p['email'],
                        'mot_de_passe' => $p['mot_de_passe'],
                        'telephone' => $p['telephone'],
                        'type_utilisateur' => $p['type_utilisateur'],
                        'date_birth' => $p['date_birth'],
                        'profile_image' => $p['profile_image'] ?? 'default.jpg',
                        'banner_image' => $p['banner_image'] ?? 'default.jpg'
                    ];
                }

                echo "<script>window.top.location.href = 'settings_dashboard.php';</script>";
                exit;
            } catch (Exception $e) {
                echo "<p style='color:red;'>Erreur: " . $e->getMessage() . "</p>";
            }
        }
    } else {
        echo "<p style='color:red;'>Utilisateur non trouvé.</p>";
    }
} else {
    echo "<p style='color:red;'>Aucun utilisateur connecté.</p>";
}

ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profile Interface</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap"/>
  <style>
    :root {
      --bg-color: #f8f9fc;
      --text-color: #111827;
      --container-bg: white;
      --border-color: #e5e7eb;
      --secondary-bg: #e5e7eb;
      --secondary-text: #374151;
      --input-bg: white;
      --input-border: #d1d5db;
      --avatar-upload-bg: #f9fafb;
      --shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    [data-theme="dark"] {
      --bg-color: #1f2937;
      --text-color: #f3f4f6;
      --container-bg: #374151;
      --border-color: #4b5563;
      --secondary-bg: #4b5563;
      --secondary-text: #d1d5db;
      --input-bg: #4b5563;
      --input-border: #6b7280;
      --avatar-upload-bg: #2d3748;
      --shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: var(--bg-color);
      color: var(--text-color);
      transition: background 0.3s ease, color 0.3s ease;
    }
    .layout { display: flex; height: 100vh; }
    .sidebar {
      width: 240px;
      background: var(--container-bg);
      padding: 24px;
      border-right: 1px solid var(--border-color);
    }
    .main-content { flex: 1; padding: 40px; overflow-y: auto; }
    .profile-container {
      background: var(--container-bg);
      border-radius: 16px;
      padding: 30px;
      box-shadow: var(--shadow);
    }
    .header-image-wrapper {
      position: relative;
      width: 100%;
      height: 200px;
      overflow: hidden;
      margin-bottom: 30px;
      cursor: pointer;
    }
    .header-image {
      width: 100%;
      height: 100%;
      background: url('<?php echo htmlspecialchars($banner); ?>') center/cover no-repeat;
      transition: filter 0.3s ease;
    }
    .header-image-wrapper:hover .header-image {
      filter: blur(2px) brightness(0.7);
    }
    .overlay-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: white;
      font-size: 18px;
      font-weight: 600;
      background: rgba(0, 0, 0, 0.4);
      padding: 10px 20px;
      border-radius: 10px;
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    .header-image-wrapper:hover .overlay-text {
      opacity: 1;
    }
    .profile-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--border-color);
      margin-bottom: 30px;
    }
    .profile-image {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: url('<?php echo htmlspecialchars($avatar); ?>') center/cover no-repeat;
      cursor: pointer;
    }
    .profile-info {
      flex: 1;
      margin-left: 20px;
    }
    .profile-info h2 {
      margin: 0;
      font-size: 24px;
      font-weight: 600;
    }
    .badge {
      background: #ede9fe;
      color: rgb(48, 180, 72);
      padding: 2px 8px;
      border-radius: 8px;
      font-size: 12px;
      margin-left: 8px;
    }
    [data-theme="dark"] .badge {
      background: #4c1d95;
      color: #a78bfa;
    }
    .email {
      color: #6b7280;
      font-size: 14px;
      margin-top: 4px;
    }
    [data-theme="dark"] .email {
      color: #9ca3af;
    }
    .btn {
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: 500;
      cursor: pointer;
      border: none;
      font-size: 14px;
    }
    .btn-primary {
      background-color: rgb(48, 180, 72);
      color: white;
      margin-left: 10px;
    }
    .btn-secondary {
      background-color: var(--secondary-bg);
      color: var(--secondary-text);
    }
    .section h3 {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 5px;
    }
    .section .desc {
      font-size: 14px;
      color: #6b7280;
      margin-bottom: 20px;
    }
    [data-theme="dark"] .section .desc {
      color: #9ca3af;
    }
    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-left: 30%;
    }
    .form-group {
      display: flex;
      flex-direction: column;
    }
    .full-width {
      grid-column: span 2;
    }
    label {
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 6px;
    }
    input, select {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid var(--input-border);
      font-size: 14px;
      background: var(--input-bg);
      color: var(--text-color);
    }
    .avatar-upload {
      display: flex;
      align-items: center;
      gap: 20px;
      padding: 20px;
      border: 2px dashed var(--input-border);
      border-radius: 12px;
      background: var(--avatar-upload-bg);
    }
    .avatar-preview {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: url('<?php echo htmlspecialchars($avatar); ?>') center/cover no-repeat;
      transition: background-image 0.3s ease-in-out;
    }
    .banner-preview {
      width: 64px;
      height: 64px;
      background: url('<?php echo htmlspecialchars($banner); ?>') center/cover no-repeat;
      transition: background-image 0.3s ease-in-out;
    }
    .avatar-upload a {
      color: rgb(48, 180, 72);
      text-decoration: none;
      font-weight: 500;
    }
    .file-info {
      font-size: 12px;
      color: #6b7280;
    }
    [data-theme="dark"] .file-info {
      color: #9ca3af;
    }
    .pos {
      margin-left: 80%;
      display: flex;
      gap: 10px;
    }
  </style>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Theme Toggle
      const toggleButton = document.getElementById('theme-toggle');
      const body = document.body;

      // Load saved theme from localStorage
      const savedTheme = localStorage.getItem('theme') || 'light';
      body.setAttribute('data-theme', savedTheme);
      updateToggleButton(savedTheme);

      if (toggleButton) {
        toggleButton.addEventListener('click', function() {
          const currentTheme = body.getAttribute('data-theme');
          const newTheme = currentTheme === 'light' ? 'dark' : 'light';
          body.setAttribute('data-theme', newTheme);
          localStorage.setItem('theme', newTheme);
          updateToggleButton(newTheme);
        });
      }

      function updateToggleButton(theme) {
        toggleButton.textContent = theme === 'light' ? 'Toggle Dark Mode' : 'Toggle Light Mode';
      }

      // Banner and Avatar Handling
      const headerImageWrapper = document.getElementById('headerImageWrapper');
      const headerInput = document.getElementById('headerInput');
      const headerImage = document.getElementById('headerImage');
      const bannerPreview = document.getElementById('bannerPreview');

      if (headerImageWrapper && headerInput && headerImage && bannerPreview) {
        headerImageWrapper.addEventListener('click', function(event) {
          event.preventDefault();
          headerInput.click();
        });

        headerInput.addEventListener('change', function(event) {
          const file = event.target.files[0];
          if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
              headerImage.style.backgroundImage = `url(${e.target.result})`;
              bannerPreview.style.backgroundImage = `url(${e.target.result})`;
            };
            reader.onerror = function() {
              alert('Erreur lors de la lecture du fichier de la bannière.');
            };
            reader.readAsDataURL(file);
          }
        });
      } else {
        console.error('Banner elements not found');
      }

      const profileImage = document.querySelector('.profile-image');
      const avatarInput = document.getElementById('avatarInput');
      const avatarPreview = document.getElementById('avatarPreview');

      if (profileImage && avatarInput && avatarPreview) {
        profileImage.addEventListener('click', function(event) {
          event.preventDefault();
          avatarInput.click();
        });

        avatarInput.addEventListener('change', function(event) {
          const file = event.target.files[0];
          if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
              avatarPreview.style.backgroundImage = `url(${e.target.result})`;
              profileImage.style.backgroundImage = `url(${e.target.result})`;
            };
            reader.onerror = function() {
              alert('Erreur lors de la lecture du fichier de l\'avatar.');
            };
            reader.readAsDataURL(file);
          }
        });
      } else {
        console.error('Avatar elements not found');
      }

      window.verif = function() {
        const name = document.getElementById('name').value;
        const last = document.getElementById('last').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;

        if (!name || !last || !email || !phone) {
          alert('Veuillez remplir tous les champs requis.');
          return false;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
          alert('Veuillez entrer une adresse email valide.');
          return false;
        }

        return true;
      };
    });
  </script>
</head>

<body data-theme="light">
<div class="header-image-wrapper" id="headerImageWrapper">
  <div class="header-image" id="headerImage"></div>
  <div class="overlay-text">Change Banner</div>
</div>

<div class="profile-container">
  <div class="profile-header">
    <div class="profile-image"></div>
    <div class="profile-info">
      <h2><?php echo htmlspecialchars("$prenom $nom"); ?> <span class="badge"><?php echo htmlspecialchars($type); ?></span></h2>
      <div class="email"><?php echo htmlspecialchars($email); ?></div>
    </div>
    <button id="theme-toggle" class="btn btn-secondary">Toggle Dark Mode</button>
  </div>

  <table>
    <tr>
      <td>
        <div class="form-group">
          <h2>Personal Info</h2>
          <p class="desc">You can change your personal information <br>settings here.</p><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
        </div>
      </td>
      <td>
        <form method="POST" action="" enctype="multipart/form-data" onsubmit="return verif()">
          <div class="form-grid">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>" />
            <div class="form-group">
              <label>First Name</label>
              <input type="text" name="nom" id="name" value="<?php echo htmlspecialchars($nom); ?>" />
            </div>
            <div class="form-group">
              <label>Last Name</label>
              <input type="text" name="prenom" id="last" value="<?php echo htmlspecialchars($prenom); ?>" />
            </div>
            <div class="form-group">
              <label>Email Address</label>
              <input type="text" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" />
            </div>
            <input type="hidden" name="mdp" value="<?php echo htmlspecialchars($mdp); ?>" />
            <div class="form-group">
              <label>Birth Date (optional)</label>
              <input type="date" name="date_birth" value="<?php echo htmlspecialchars($birth); ?>" />
            </div>
            <div class="form-group">
              <label>Phone Number</label>
              <input type="number" name="phone" id="phone" value="<?php echo htmlspecialchars($phone); ?>" />
            </div>
            <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>" />
            <div class="form-group full-width">
              <label>Change Avatar</label>
              <div class="avatar-upload">
                <div class="avatar-preview" id="avatarPreview"></div>
                <div>
                  <label for="avatarInput" style="cursor: pointer; color: rgb(48, 180, 72); font-weight: 500;">Click here</label>
                  <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display: none;">
                  <p class="file-info">Supported Format: SVG, JPG, PNG (10mb each)</p>
                </div>
              </div>
            </div>
            <div class="form-group full-width">
              <label>Change Banner</label>
              <div class="avatar-upload">
                <div class="banner-preview" id="bannerPreview"></div>
                <div>
                  <label for="headerInput" style="cursor: pointer; color: rgb(48, 180, 72); font-weight: 500;">Click here</label>
                  <input type="file" id="headerInput" name="banner" accept="image/*" style="display: none;">
                  <p class="file-info">Supported Format: SVG, JPG, PNG (10mb each)</p>
                </div>
              </div>
            </div>
          </div>
          <br><br>
          <div class="pos">
            <input type="reset" value="Cancel" class="btn btn-secondary">
            <input type="submit" name="submit" class="btn btn-primary" value="Save">
          </div>
        </form>
      </td>
    </tr>
  </table>
</div>
</body>
</html>
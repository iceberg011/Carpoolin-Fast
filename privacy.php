<?php
session_start();

include "dashboard/assets/php/utilisateur/controller/utilisateurP.php";
include "dashboard/assets/php/utilisateur/model/utilisateur.php";

// Check if user is logged in
$user = $_SESSION['user'] ?? [];
if (empty($user) || empty($user['id_utilisateur'])) {
    error_log("No valid user session found: " . json_encode($user));
    header('Location: login.php');
    exit();
}

// Initialize user data
$sessionId = $user['id_utilisateur'] ?? '';
$prenom = $user['prenom'] ?? '';
$nom = $user['nom'] ?? '';
$email = $user['email'] ?? '';
$phone = $user['telephone'] ?? '';
$type = $user['type_utilisateur'] ?? '';
$date = $user['date_inscription'] ?? '';
$avatar = $user['profile_image'] ?? 'assets/img/profile/default.jpg';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    error_log("Generated new CSRF token: " . $_SESSION['csrf_token']);
}

// Extract and store user ID from URL
$userId = null;
if (isset($_GET['id']) && is_numeric($_GET['id']) && $_GET['id'] > 0) {
    $userId = (int)$_GET['id'];
    $_SESSION['temp_user_id'] = $userId;
    error_log("Extracted user ID from URL: $userId");
} elseif (isset($_SESSION['temp_user_id']) && is_numeric($_SESSION['temp_user_id']) && $_SESSION['temp_user_id'] > 0) {
    $userId = (int)$_SESSION['temp_user_id'];
    error_log("Using stored session user ID: $userId");
} else {
    $userId = (int)$sessionId;
    $_SESSION['temp_user_id'] = $userId;
    error_log("Falling back to session user ID: $userId");
}

// Validate user ID
if (!$userId) {
    $error = "No valid user ID found.";
    error_log("No valid user ID found, session: " . json_encode($user));
} else {
    $pc = new utilisateurP();
    $error = '';
    $success = '';

    // Debug: Log session and user ID
    error_log("Session user ID: $sessionId, Selected user ID: $userId");

    // Fetch user by ID
    $p = $pc->getuser($userId);
    error_log("getuser($userId) result: " . json_encode($p));

    if (!$p || !is_array($p) || empty($p['id_utilisateur'])) {
        $error = "User ID $userId not found.";
        error_log("User not found for ID: $userId, getuser result: " . json_encode($p));
    }

    if (isset($_POST['submit'])) {
        error_log("Form submitted with POST data: " . json_encode(array_keys($_POST)));
        
        // Verify CSRF token
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $error = "Invalid CSRF token.";
            error_log("Invalid CSRF token for user ID: $userId, received: " . ($_POST['csrf_token'] ?? 'none'));
        } else {
            $last = trim($_POST['last_pass'] ?? '');
            $new = trim($_POST['new'] ?? '');
            $conf = trim($_POST['conf'] ?? '');

            // Validate inputs
            if (empty($last) || empty($new) || empty($conf)) {
                $error = "All fields are required.";
            } elseif (!$pc->verifyPassword($userId, $last)) {
                $error = "Old password is incorrect for user ID: $userId.";
                error_log("Password verification failed for user ID: $userId");
            } elseif ($new !== $conf) {
                $error = "New passwords do not match.";
            } elseif (strlen($new) < 8) {
                $error = "New password must be at least 8 characters.";
            } else {
                // Update password
                try {
                    $pc->modifier_pass($userId, $new);
                    $success = "Password updated successfully for user ID: $userId.";
                    error_log("Password updated successfully for user ID: $userId");
                    // Regenerate CSRF token and session ID
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    session_regenerate_id(true);
                    header("Location: privacy.php?id=$userId&success=1");
                    exit();
                } catch (Exception $e) {
                    $error = "Failed to update password for user ID: $userId.";
                    error_log("Error updating password for user ID: $userId, Error: " . $e->getMessage());
                }
            }
        }
    }
}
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
      --shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: var(--bg-color);
      color: var(--text-color);
      transition: background 0.3s ease, color 0.3s ease;
    }

    .profile-container {
      background: var(--container-bg);
      border-radius: 16px;
      padding: 30px;
      max-width: 900px;
      margin: auto;
      box-shadow: var(--shadow);
      margin-top: 17%;
    }

    .profile-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--border-color);
      padding-bottom: 20px;
      margin-bottom: 30px;
    }

    .profile-image {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: #ccc url('<?php echo htmlspecialchars($avatar); ?>') center/cover no-repeat;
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
      margin-left: 20%;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    label {
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 6px;
    }

    input {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid var(--input-border);
      font-size: 14px;
      background: var(--input-bg);
      color: var(--text-color);
    }

    .pos {
      margin-top: 30px;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-left: 9%;
    }

    .error-message {
      color: red;
      font-size: 14px;
      margin-top: 10px;
    }

    .success-message {
      color: green;
      font-size: 14px;
      margin-top: 10px;
    }

    .error {
      color: red;
      font-size: 12px;
      margin-top: 4px;
    }
  </style>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      console.log("DOM loaded, initializing JavaScript");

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

      const form = document.getElementById("private");
      
      form.addEventListener("submit", function (event) {
        console.log("Form submit event triggered");
        if (!verif()) {
          console.log("Validation failed, preventing submission");
          event.preventDefault();
        } else {
          console.log("Validation passed, allowing submission");
        }
      });

      document.getElementById('last_pass').addEventListener("keyup", function () {
        verifyField('last_pass');
      });

      document.getElementById('new').addEventListener("keyup", function () {
        verifyField('new');
        verifyConfirmPassword('conf');
      });

      document.getElementById('conf').addEventListener("keyup", function () {
        verifyConfirmPassword('conf');
      });

      function verif() {
        console.log("Running verif()");
        let isValid = true;
        document.querySelectorAll(".error").forEach(el => el.remove());

        if (!verifyField('last_pass')) isValid = false;
        if (!verifyField('new')) isValid = false;
        if (!verifyConfirmPassword('conf')) isValid = false;

        console.log("Validation result: " + isValid);
        return isValid;
      }

      function verifyField(inputId) {
        console.log("Verifying field: " + inputId);
        let input = document.getElementById(inputId);
        let value = input.value.trim();
        if (value.length === 0) {
          showError(inputId, 'This field is required.');
          return false;
        } else if (inputId === 'new' && value.length < 8) {
          showError(inputId, 'Password must be at least 8 characters.');
          return false;
        } else {
          removeMessage(inputId);
          return true;
        }
      }

      function verifyConfirmPassword(inputId) {
        console.log("Verifying confirm password");
        let input = document.getElementById(inputId);
        let confirmPass = input.value.trim();
        let newPass = document.getElementById('new').value.trim();
        if (confirmPass.length === 0) {
          showError(inputId, 'This field is required.');
          return false;
        } else if (confirmPass !== newPass) {
          showError(inputId, 'Passwords do not match.');
          return false;
        } else {
          removeMessage(inputId);
          return true;
        }
      }

      function showError(inputId, message) {
        console.log("Showing error for " + inputId + ": " + message);
        let input = document.getElementById(inputId);
        removeMessage(inputId);
        let errorElement = document.createElement("div");
        errorElement.className = "error";
        errorElement.textContent = message;
        input.parentNode.appendChild(errorElement);
      }

      function removeMessage(inputId) {
        let parent = document.getElementById(inputId).parentNode;
        let oldMessages = parent.querySelectorAll(".error");
        oldMessages.forEach(el => el.remove());
      }
    });
  </script>
</head>

<body data-theme="light">
  <div class="profile-container">
    <div class="profile-header">
      <div class="profile-image"></div>
      <div class="profile-info">
        <h2>
          <?php echo htmlspecialchars("$prenom $nom"); ?>
          <span class="badge"><?php echo htmlspecialchars($type); ?></span>
        </h2>
        <div class="email"><?php echo htmlspecialchars($email); ?></div>
      </div>
      <button id="theme-toggle" class="btn btn-secondary">Toggle Dark Mode</button>
    </div>
    <table>
      <tr>
        <td>
          <div class="section">
            <h3>Security</h3>
            <p class="desc">You can change your password here.</p><br><br><br><br><br><br><br><br><br><br><br><br>
          </div>
        </td>
        <td>
          <?php if (!$userId): ?>
            <p class="error-message">No valid user ID found. Please access this page with a valid ID.</p>
          <?php else: ?>
            <form method="POST" action="privacy.php?id=<?php echo htmlspecialchars($userId); ?>" id="private">
              <?php if ($error): ?>
                <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
              <?php endif; ?>
              <?php if ($success): ?>
                <p class="success-message"><?php echo htmlspecialchars($success); ?></p>
              <?php endif; ?>
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>" />
              <div class="form-grid">
                <div class="form-group">
                  <label>Last Password</label>
                  <input type="password" id="last_pass" placeholder="Current Password" name="last_pass" />
                </div>
                <div class="form-group">
                  <label>New Password</label>
                  <input type="password" id="new" placeholder="New Password" name="new"  />
                </div>
                <div class="form-group">
                  <label>Confirm Password</label>
                  <input type="password" id="conf" placeholder="Confirm Password" name="conf"  />
                </div>
              </div>
              <div class="pos">
                <button type="reset" class="btn btn-secondary">Cancel</button>
                <button type="submit" name="submit" class="btn btn-primary">Save</button>
              </div>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>
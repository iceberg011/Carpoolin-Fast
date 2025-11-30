<?php
include_once __DIR__ . "/../controller/utilisateurP.php";
include_once __DIR__ . "/../model/utilisateur.php";

$pc = new utilisateurP();

if (isset($_GET['id'])) {
    $p = $pc->getuser($_GET['id']);

    if ($p) { 
        if (isset($_POST['submit'])) {                
                $user = new utilisateur(
                    $_POST["nom"],        
                    $_POST["prenom"],      
                    $_POST["email"],       
                    $_POST["pass"],         
                    $_POST["tel"],
                    $_POST["date"],            
                    $_POST["type"] ,
                    ""        
                );

                $pc->modifier($_POST['id'], $user);

                header('Location: Listeutilisateur.php');
            
        }
    } else {
        echo "<p style='color:red;'>Utilisateur non trouvé.</p>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <meta http-equiv="Content-Security-Policy" content="script-src 'self' 'unsafe-inline';">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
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
            --shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            --border-radius: 12px;
            --transition-speed: 0.3s;
        }

        [data-theme="dark"] {
            --primary-color: #388e3c;
            --primary-hover: #4caf50;
            --secondary-color: #121212;
            --accent-color: #66bb6a;
            --accent-hover: #81c784;
            --light-color: #1e1e1e;
            --dark-color: #f8f9fa;
            --text-primary:rgb(0, 0, 0);
            --text-secondary:rgb(0, 0, 0);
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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        .box_sss {
            margin-top: 20%;
            background-color: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 500px;
            align-items: center;
        }

        [data-theme="dark"] .box_sss {
            background-color: var(--secondary-color);
        }

        .container {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        input, select {
            box-sizing: border-box;
            margin: 8px 0;
            padding: 12px;
            font-size: 14px;
            border: 1px solid var(--text-secondary);
            border-radius: var(--border-radius);
            width: 100%;
            background-color: var(--light-color);
            color: var(--text-primary);
        }

        [data-theme="dark"] input,
        [data-theme="dark"] select {
            background-color: var(--dark-color);
            color: var(--text-primary);
            border-color: var(--text-secondary);
        }

        input[readonly] {
            background-color:rgb(255, 255, 255);
            cursor: not-allowed;
        }

        [data-theme="dark"] input[readonly] {
            background-color:rgb(255, 255, 255);
        }

        .btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: var(--border-radius);
            font-size: 16px;
            cursor: pointer;
            margin-top: 12px;
            transition: all var(--transition-speed) ease;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn:active {
            transform: translateY(0);
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .back-button-container {
            position: absolute;
            top: 20px;
            left: 20px;
        }

        .btn-back {
            background-color: var(--text-secondary);
            text-decoration: none;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            color: white;
            transition: all var(--transition-speed) ease;
            display: inline-block;
        }

        .btn-back:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-top: 4px;
        }

        .error-message {
            color: red;
            font-size: 14px;
            margin-bottom: 16px;
            text-align: center;
        }

        @media (max-width: 992px) {
            .box_sss {
                margin-top: 10%;
                padding: 1.5rem;
            }

            .back-button-container {
                top: 10px;
                left: 10px;
            }
        }
    </style>
    <script>
        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme || 'light');
        }

        window.addEventListener('DOMContentLoaded', function () {
            const savedTheme = localStorage.getItem('theme') || 'light';
            applyTheme(savedTheme);

            if (window.parent !== window) {
                window.parent.postMessage({ type: 'getTheme' }, '*');
            }

            const form = document.getElementById("modif");

            form.addEventListener("submit", function (event) {
                event.preventDefault();
                if (verif()) {
                    form.submit();
                }
            });

            document.getElementById('name').addEventListener("keyup", function () {
                verifierChampTexte1("name");
            });

            document.getElementById('last').addEventListener("keyup", function () {
                verifierChampTexte2("last");
            });

            document.getElementById('email').addEventListener("keyup", function () {
                verifierEmail("email");
            });

            document.getElementById('pass').addEventListener("keyup", function () {
                verifierPass("pass");
            });

            document.getElementById('phone').addEventListener("keyup", function () {
                verifierPhone("phone");
            });
        });

        window.addEventListener('message', (event) => {
            if (event.data.theme) {
                applyTheme(event.data.theme);
                localStorage.setItem('theme', event.data.theme);
            }
        });

        function verif() {
            let isValid = true;

            document.querySelectorAll(".error").forEach(el => el.remove());

            if (!verifierChampTexte1("name")) isValid = false;
            if (!verifierChampTexte2("last")) isValid = false;
            if (!verifierEmail("email")) isValid = false;
            if (!verifierPass("pass")) isValid = false;
            if (!verifierPhone("phone")) isValid = false;

            return isValid;
        }

        function verifierChampTexte1(inputId) {
            let input = document.getElementById(inputId);
            let value = input.value.trim();
            if (value.length == 0) {
                showError(inputId, `Invalid First name`);
                return false;
            } else {
                removeMessage(inputId);
                return true;
            }
        }

        function verifierChampTexte2(inputId) {
            let input = document.getElementById(inputId);
            let value = input.value.trim();
            if (value.length == 0) {
                showError(inputId, `Invalid last name`);
                return false;
            } else {
                removeMessage(inputId);
                return true;
            }
        }

        function verifierEmail(inputId) {
            let input = document.getElementById(inputId);
            let x = input.value.trim();
            let p1 = x.indexOf("@");
            let p2 = x.indexOf(".");
            if (p1==-1 || p2==-1 || p1>p2 || x.length == 0) {
                showError(inputId, "Invalid E-mail");
                return false;
            } else {
                removeMessage(inputId);
                return true;
            }
        }

        function verifierPass(inputId) {
            let input = document.getElementById(inputId);
            let pass = input.value.trim();
            if (pass.length == 0) {
                showError(inputId, "Invalid password");
                return false;
            } else {
                removeMessage(inputId);
                return true;
            }
        }

        function verifierPhone(inputId) {
            let input = document.getElementById(inputId);
            let x = input.value.trim();
            if (x.length != 8 || isNaN(x)) {
                showError(inputId, "The phone number must contain 8 digits");
                return false;
            } else {
                removeMessage(inputId);
                return true;
            }
        }

        function showError(inputId, message) {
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
    </script>
</head>
<body>
     <div class="container">
        <div class="box_sss">
            <div class="back-button-container">
                <a href="listeutilisateur.php" class="btn-back">Back</a>
            </div>
            <form method="POST" action="" onsubmit="return verif()" >
        
                    <div class="form-group">
                        <label for="id">User ID</label>
                        <input type="text" name="id" id="id" value="<?php echo htmlspecialchars($p['id_utilisateur'] ?? ''); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="name">First Name</label>
                        <input type="text" id="name" name="nom" value="<?php echo htmlspecialchars($p['nom'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="last">Last Name</label>
                        <input type="text" id="last" name="prenom" value="<?php echo htmlspecialchars($p['prenom'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($p['email'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="pass">Password</label>
                        <input type="text" id="pass" name="pass" value="<?php echo htmlspecialchars($p['mot_de_passe'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="type">User Type</label>
                        <select name="type">
                            <option value="User" <?= ($p['type_utilisateur'] == 'user') ? 'selected' : '' ?>>User</option>
                            <option value="Carpooler" <?= ($p['type_utilisateur'] == 'carpooler') ? 'selected' : '' ?>>Carpooler</option>
                            <option value="Admin" <?= ($p['type_utilisateur'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                        </select><br>
                    </div>
                    <div class="form-group">
                        <label for="date">Inscription Date</label>
                        <input type="datetime-local" id="date" name="date" value="<?php echo isset($p['date_inscription']) ? htmlspecialchars(date('Y-m-d\TH:i', strtotime($p['date_inscription']))) : ''; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="number" id="phone" name="tel" value="<?php echo htmlspecialchars($p['telephone'] ?? ''); ?>">
                    </div>
                    <input type="submit" name="submit" value="Modify" class="btn">
            </form>
        </div>
    </div>

    
</body>
</html>
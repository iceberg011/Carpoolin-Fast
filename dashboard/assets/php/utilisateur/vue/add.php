<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <title>Add User</title>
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
            --text-primary: #f8f9fa;
            --text-secondary: #adb5bd;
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

        .btnn {
            background-color: var(--secondary-color);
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

        .btnn:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btnn:active {
            transform: translateY(0);
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .topnav {
            position: relative;
            overflow: visible;
        }

        table {
            width: 100%;
            margin-bottom: 1rem;
        }

        .center {
            display: flex;
            justify-content: center;
            width: 100%;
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

        .error {
            color: red;
            font-size: 12px;
            margin-top: 4px;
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
            // Apply saved theme or request theme from parent
            const savedTheme = localStorage.getItem('theme') || 'light';
            applyTheme(savedTheme);

            if (window.parent !== window) {
                window.parent.postMessage({ type: 'getTheme' }, '*');
            }

            // Form validation
            const form = document.getElementById("add");

            form.addEventListener("submit", function (event) {
                event.preventDefault();
                if (verif()) {
                    form.submit();
                }
            });

            document.getElementById('name').addEventListener("keyup", function () {
                verifierChampTexte("name", "Invalid first name");
            });

            document.getElementById('last').addEventListener("keyup", function () {
                verifierChampTexte("last", "Invalid last name");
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

            if (!verifierChampTexte("name", "Invalid first name")) isValid = false;
            if (!verifierChampTexte("last", "Invalid last name")) isValid = false;
            if (!verifierEmail("email")) isValid = false;
            if (!verifierPass("pass")) isValid = false;
            if (!verifierPhone("phone")) isValid = false;

            return isValid;
        }

        function verifierChampTexte(inputId, message) {
            const input = document.getElementById(inputId);
            const value = input.value.trim();
            if (value.length === 0) {
                showError(inputId, message);
                return false;
            } else {
                removeMessage(inputId);
                return true;
            }
        }

        function verifierEmail(inputId) {
            const input = document.getElementById(inputId);
            const x = input.value.trim();
            const p1 = x.indexOf("@");
            const p2 = x.indexOf(".");
            if (p1 === -1 || p2 === -1 || p1 > p2 || x.length === 0) {
                showError(inputId, "Invalid E-mail");
                return false;
            } else {
                removeMessage(inputId);
                return true;
            }
        }

        function verifierPass(inputId) {
            const input = document.getElementById(inputId);
            const pass = input.value.trim();
            if (pass.length === 0) {
                showError(inputId, "Invalid password");
                return false;
            } else {
                removeMessage(inputId);
                return true;
            }
        }

        function verifierPhone(inputId) {
            const input = document.getElementById(inputId);
            const x = input.value.trim();
            if (x.length !== 8 || isNaN(x)) {
                showError(inputId, "The phone number must contain 8 digits");
                return false;
            } else {
                removeMessage(inputId);
                return true;
            }
        }

        function showError(inputId, message) {
            removeMessage(inputId);
            const input = document.getElementById(inputId);
            const errorElement = document.createElement("div");
            errorElement.className = "error";
            errorElement.textContent = message;
            input.parentNode.appendChild(errorElement);
        }

        function removeMessage(inputId) {
            const parent = document.getElementById(inputId).parentNode;
            const oldMessages = parent.querySelectorAll(".error");
            oldMessages.forEach(el => el.remove());
        }
    </script>
</head>
<body>
    <form method="POST" id="add" action="ajoututilisateur.php">
        <div class="box_sss">
            <div class="back-button-container">
                <a href="listeutilisateur.php" class="btn btn-back">Back</a>
            </div>
            <div class="container">
                <div style="display: flex; gap: 10px; margin-bottom: 1rem;">
                    <div style="width: 100%;">
                        <label for="name" style="display:none;">First name</label>
                        <input type="text" placeholder="First name" id="name" name="name" />
                    </div>
                    <div style="width: 100%;">
                        <label for="last" style="display:none;">Last name</label>
                        <input type="text" placeholder="Last name" id="last" name="last" />
                    </div>
                </div>
                <label for="email" style="display:none;">Email</label>
                <input type="text" Placeholder="Email" id="email" name="email" />

                <label for="phone" style="display:none;">Phone</label>
                <input type="text" placeholder="Phone Number" id="phone" name="phone" />

                <label for="type" style="display:none;">Type</label>
                <select name="type" id="type">
                    <option value="User">User</option>
                    <option value="Carpooler">Carpooler</option>
                    <option value="Admin">Admin</option>
                </select>

                <label for="pass" style="display:none;">Password</label>
                <input type="password" placeholder="Password" id="pass" name="password" />

                <table>
                    <tr>
                        <td><input type="submit" value="Save" class="btn" /></td>
                        <td><input type="reset" value="Cancel" class="btnn" /></td>
                    </tr>
                </table>
            </div>
        </div>
    </form>
</body>
</html>
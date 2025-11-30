<!DOCTYPE html>
<html>
<head>
  <title>Register Face</title>
  <style>
    body { text-align: center; background: #111; color: white; font-family: sans-serif; }
    input, button { margin-top: 10px; padding: 10px; font-size: 16px; }
    video, canvas { margin-top: 20px; border: 2px solid white; }
    .error { color: red; }
  </style>
</head>
<body>
  <h2>📝 Register Your Face</h2>
  <input type="text" id="prenom" placeholder="Enter First Name (Prénom)" /><br>
  <input type="text" id="nom" placeholder="Enter Last Name (Nom)" /><br>
  <input type="email" id="email" placeholder="Enter Your Email (e.g. your_email@gmail.com)" /><br>
  <input type="tel" id="telephone" placeholder="Enter Phone Number (e.g. 1234567890)" /><br>
  <input type="password" id="password" placeholder="Enter Password" /><br>
  <video id="webcam" autoplay playsinline width="640" height="480"></video><br>
  <button onclick="captureAndRegister()">Register Face</button>
  <canvas id="canvas" width="640" height="480" style="display:none;"></canvas>
  <div id="error" class="error"></div>

  <script>
    const video = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    const errorDiv = document.getElementById('error');

    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            video.srcObject = stream;
        })
        .catch(err => {
            console.error("Webcam error:", err);
            errorDiv.innerText = "Failed to access webcam: " + err.message;
        });

    function captureAndRegister() {
        const prenom = document.getElementById('prenom').value.trim();
        const nom = document.getElementById('nom').value.trim();
        const email = document.getElementById('email').value.trim();
        const telephone = document.getElementById('telephone').value.trim();
        const password = document.getElementById('password').value.trim();

        if (!prenom || !nom || !email || !telephone || !password) {
            errorDiv.innerText = "Please fill in all fields!";
            return;
        }

        ctx.drawImage(video, 0, 0, 640, 480);
        const imageData = canvas.toDataURL('image/png');
        if (!imageData.startsWith('data:image/png;base64,')) {
            errorDiv.innerText = "Failed to capture image from webcam!";
            return;
        }

        console.log("Sending data:", { prenom, nom, email, telephone, password, image: imageData.substring(0, 50) + "..." });

        fetch('register.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ prenom, nom, email, telephone, password, image: imageData })
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok: ' + res.statusText);
            return res.text();
        })
        .then(text => {
            alert(text);
            if (text.includes("✅")) {
                window.location.href = "../01_landing_page.php";
            }
        })
        .catch(err => {
            errorDiv.innerText = "❌ Error: " + err.message;
        });
    }
  </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign In / Sign Up</title>
  <style>

    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background:  url('assets/img/img-article-full-1.jpg')  ;
      background-size: 120% ;
   
      font-family: 'Segoe UI', sans-serif;
    }


    .btn-container {
    
      text-align: center;
    }

    button {
      background-color: rgba(0, 255, 0, 0.14);
      color: #e6ffe6;
      border: 2px solid #00ff00;
      padding: 15px 35px;
      margin: 20px;
      font-size: 1.3rem;
      border-radius: 12px;
      cursor: pointer;
      box-shadow: 0 0 10px #00ff00;
      transition: all 0.3s ease;
    }

    button:hover {
      background-color: #00ff00;
      color: #003300;
      box-shadow: 0 0 20px #00ff00, 0 0 40px #00ff00;
      transform: scale(1.08);
    }
  </style>
</head>
<body>
  <a href="01_landing_page.php" style="text-decoration: none; color: #fff;">
  <img src="assets/img/logo.png" alt="Logo"></a>
  <div class="btn-container">
    
    <button  onclick="location.href='sign-in.php'">Sign In</button>
    <button  onclick="location.href='sign-up.php'">Sign Up</button>
  </div>
</body>
</html>

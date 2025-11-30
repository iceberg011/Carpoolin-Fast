<?php
session_start();
require "assets/php/utilisateur/connection.php";
require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$conn = config::getConnexion();

$email = "";
$name = "";
$errors = [];

function sendMail($to, $subject, $code, $messageType) {
    $mail = new PHPMailer(true);
    try {
        // SMTP setup
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'aminegaming275@gmail.com';
        $mail->Password   = 'nxztqryqfwcsjaey'; 
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('aminegaming275@gmail.com', 'Fast Ride');
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;

        // Professional email template with green theme
        $logoUrl = 'https://via.placeholder.com/150x50.png?text=Fast+Ride'; 
        $companyName = 'Fast Ride';
        $supportEmail = 'support@fastride.com';

        if ($messageType === 'verification') {
            $greeting = 'Welcome to Fast Ride!';
            $mainMessage = 'Thank you for signing up. Please use the verification code below to activate your account:';
            $actionText = 'Verification Code:';
        } else {
            $greeting = 'Password Reset Request';
            $mainMessage = 'You have requested to reset your password. Use the code below to proceed:';
            $actionText = 'Reset Code:';
        }

        $body = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
                .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                .header { background: #28a745; padding: 20px; text-align: center; border-top-left-radius: 8px; border-top-right-radius: 8px; }
                .header img { max-width: 150px; }
                .content { padding: 30px; color: #333333; }
                .content h1 { font-size: 24px; color: #28a745; margin-bottom: 20px; }
                .content p { font-size: 16px; line-height: 1.5; margin-bottom: 20px; }
                .code { font-size: 28px; font-weight: bold; color: #28a745; text-align: center; margin: 20px 0; padding: 10px; background: #e6f4ea; border-radius: 5px; }
                .footer { background: #f4f4f4; padding: 20px; text-align: center; font-size: 14px; color: #666666; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; }
                .footer a { color: #28a745; text-decoration: none; }
                @media only screen and (max-width: 600px) {
                    .container { margin: 10px; }
                    .content { padding: 20px; }
                    .header img { max-width: 120px; }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <img src="' . htmlspecialchars($logoUrl) . '" alt="' . htmlspecialchars($companyName) . ' Logo">
                </div>
                <div class="content">
                    <h1>' . htmlspecialchars($greeting) . '</h1>
                    <p>' . htmlspecialchars($mainMessage) . '</p>
                    <div class="code">' . htmlspecialchars($code) . '</div>
                    <p>Please enter this code in the verification page to complete the process.</p>
                    <p>If you did not request this, please ignore this email or contact us at <a href="mailto:' . htmlspecialchars($supportEmail) . '">' . htmlspecialchars($supportEmail) . '</a>.</p>
                </div>
                <div class="footer">
                    <p>© ' . date('Y') . ' ' . htmlspecialchars($companyName) . '. All rights reserved.</p>
                    <p><a href="mailto:' . htmlspecialchars($supportEmail) . '">Contact Support</a></p>
                </div>
            </div>
        </body>
        </html>';

        $mail->Body = $body;
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// VERIFY OTP
if (isset($_POST['check'])) {
    $_SESSION['info'] = "";
    $otp_code = trim($_POST['otp']);
    $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE code = :code");
    $stmt->execute(['code' => $otp_code]);
    if ($stmt->rowCount() > 0) {
        $fetch = $stmt->fetch();
        $email = $fetch['email'];
        $update = $conn->prepare("UPDATE utilisateur SET code = 0 WHERE email = :email");
        $update->execute(['email' => $email]);
        $_SESSION['name'] = $fetch['name'];
        $_SESSION['email'] = $email;
        header('location: home.php');
        exit();
    } else {
        $errors['otp-error'] = "Invalid code!";
    }
}

// FORGOT PASSWORD REQUEST
if (isset($_POST['check-email'])) {
    $email = htmlspecialchars(trim($_POST['email']));
    $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE email = :email");
    $stmt->execute(['email' => $email]);
    if ($stmt->rowCount() > 0) {
        $code = rand(111111, 999999);
        $update = $conn->prepare("UPDATE utilisateur SET code = :code WHERE email = :email");
        $update->execute(['code' => $code, 'email' => $email]);
        if (sendMail($email, "Password Reset Code", $code, 'reset')) {
            $_SESSION['info'] = "OTP sent to $email";
            $_SESSION['email'] = $email;
            header('location: reset-code.php');
        } else {
            $errors['otp-error'] = "Failed to send code!";
        }
    } else {
        $errors['email'] = "Email not found!";
    }
}

// VERIFY RESET OTP
if (isset($_POST['check-reset-otp'])) {
    $_SESSION['info'] = "";
    $otp_code = trim($_POST['otp']);
    $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE code = :code");
    $stmt->execute(['code' => $otp_code]);
    if ($stmt->rowCount() > 0) {
        $fetch = $stmt->fetch();
        $_SESSION['email'] = $fetch['email'];
        $_SESSION['info'] = "Create a new password.";
        header('location: new-password.php');
    } else {
        $errors['otp-error'] = "Invalid code!";
    }
}

// CHANGE PASSWORD
if (isset($_POST['change-password'])) {
    $_SESSION['info'] = "";
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if ($password !== $cpassword) {
        $errors['password'] = "Passwords do not match!";
    } else {
        $email = $_SESSION['email'];
        $update = $conn->prepare("UPDATE utilisateur SET code = 0, mot_de_passe = :password WHERE email = :email");
        $update->execute(['password' => $password, 'email' => $email]);
        $_SESSION['info'] = "Password changed successfully!";
        header('Location: password-changed.php');
    }
}

// REDIRECT LOGIN
if (isset($_POST['sign-in'])) {
    header('Location: sign-in.php');
}
?>
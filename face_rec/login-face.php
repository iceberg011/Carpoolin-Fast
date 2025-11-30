<?php
session_start();
session_regenerate_id(true);

// Log the request for debugging
error_log("login-face.php called with POST: " . json_encode($_POST));

// Check if image data is provided
if (!isset($_POST['image']) || empty($_POST['image'])) {
    error_log("No image data provided");
    header("Location: login-face.html?error=No image data provided");
    exit;
}

$imageData = $_POST['image'];
$filteredData = substr($imageData, strpos($imageData, ',') + 1);
$unencoded = base64_decode($filteredData);

// Save the image temporarily
$tempFile = tempnam(sys_get_temp_dir(), 'face_') . '.jpg';
file_put_contents($tempFile, $unencoded);

if (!file_exists($tempFile)) {
    error_log("Failed to save temporary image");
    header("Location: login-face.html?error=Failed to save image");
    exit;
}

// Run face_login.py to identify the user
$command = "python face_login.py " . escapeshellarg($tempFile);
$output = [];
$return_var = 0;
exec($command, $output, $return_var);

unlink($tempFile); // Clean up temporary file

if ($return_var !== 0 || empty($output)) {
    error_log("Face recognition failed: " . implode("\n", $output));
    header("Location: login-face.html?error=No match found or recognition failed");
    exit;
}

$user_id = trim($output[0]); // Assume face_login.py outputs the user_id on success
error_log("Identified user_id from face recognition: " . $user_id);

// Verify with authenticate_face.php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/Carpooler/html/face_rec/authenticate_face.php");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['user_id' => $user_id]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

if ($response === false) {
    error_log("CURL request to authenticate_face.php failed");
    header("Location: login-face.html?error=Authentication server error");
    exit;
}

$result = json_decode($response, true);
error_log("Authentication response: " . json_encode($result));

if ($result && $result['success']) {
    $redirect = $result['redirect'] ?? '../01_landing_page.php';
    header("Location: " . $redirect);
    exit;
} else {
    header("Location: ../sign-up.php?error=" . urlencode($result['error'] ?? 'User not found'));
    exit;
}
?>
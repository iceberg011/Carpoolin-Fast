<?php
require_once 'config.php';

$conn = config::getConnexion();


$data = json_decode(file_get_contents("php://input"), true);


if (empty($data['prenom']) || empty($data['nom']) || empty($data['email']) || empty($data['telephone']) || empty($data['password']) || empty($data['image'])) {
    $missing_fields = [];
    if (empty($data['prenom'])) $missing_fields[] = 'prenom';
    if (empty($data['nom'])) $missing_fields[] = 'nom';
    if (empty($data['email'])) $missing_fields[] = 'email';
    if (empty($data['telephone'])) $missing_fields[] = 'telephone';
    if (empty($data['password'])) $missing_fields[] = 'password';
    if (empty($data['image'])) $missing_fields[] = 'image';
    echo "Missing required fields: " . implode(', ', $missing_fields) . "!";
    exit;
}

$prenom = preg_replace("/[^a-zA-Z]/", "", $data['prenom']);
$nom = preg_replace("/[^a-zA-Z]/", "", $data['nom']);
$email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
$telephone = preg_replace("/[^0-9]/", "", $data['telephone']); 
$password = password_hash($data['password'], PASSWORD_DEFAULT); 
$imageData = $data['image'];
$type_utilisateur = "user";
$date_inscription = date('Y-m-d H:i:s');


try {
    $stmt = $conn->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo "Email already exists!";
        exit;
    }
} catch (PDOException $e) {
    echo "Database query failed: " . $e->getMessage();
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO utilisateur (nom, prenom, email, telephone, mot_de_passe, type_utilisateur, date_inscription) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $email, $telephone, $password, $type_utilisateur, $date_inscription]);

    $id_utilisateur = $conn->lastInsertId();
} catch (PDOException $e) {
    echo "Database query failed: " . $e->getMessage();
    exit;
}

$folder = 'faces';
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$imagePath = "$folder/{$id_utilisateur}.png";

$img = str_replace('data:image/png;base64,', '', $imageData);
$img = str_replace(' ', '+', $img);
$imageDecoded = base64_decode($img);
file_put_contents($imagePath, $imageDecoded);

echo "✅ Face registered for user ID $id_utilisateur!";
?>
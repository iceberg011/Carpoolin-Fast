<?php

include_once 'dashboard/assets/php/reclamation/config.php';


// Vérifier si la requête est bien envoyée en POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: 06_contact.php?error=invalid_method");
    exit();
}

// Récupérer les données du formulaire
$type = $_POST['type_reclamation'] ?? null;
$description = $_POST['description'] ?? null;
$date = date("Y-m-d H:i:s"); // Date actuelle

// Validation des champs
if (!$type || !$description) {
    header("Location: 06_contact.php?error=missing_fields");
    exit();
}

if (strlen($description) < 10) {
    header("Location: 06_contact.php?error=short_description");
    exit();
}

$allowedTypes = ['conduite', 'paiement', 'comportement', 'autre'];
if (!in_array($type, $allowedTypes)) {
    header("Location: 06_contact.php?error=invalid_type");
    exit();
}

try {
    $db = config::getConnexion();

    // Insertion des données dans la base sans spécifier id_utilisateur et id_trajet
    $sql = "INSERT INTO reclamation (type_reclamation, description, date_reclamation) 
            VALUES (:type, :description, :date)";

    $stmt = $db->prepare($sql);
    $result = $stmt->execute([
        'type' => $type,
        'description' => $description,
        'date' => $date
    ]);

    if ($result) {
        header("Location: 06_contact.php?success=1");
        exit();
    } else {
        header("Location: 06_contact.php?error=insertion_failed");
        exit();
    }

} catch (Exception $e) {
    header("Location: 06_contact.php?error=database_error&message=" . urlencode($e->getMessage()));
    exit();
}
?>
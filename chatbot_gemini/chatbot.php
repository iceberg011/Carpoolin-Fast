<?php
// Affichage des erreurs en dev
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Toujours renvoyer du JSON
header("Content-Type: application/json");

// Ta clé Gemini (stocke-la dans un fichier .env en prod !)
$API_KEY = "AIzaSyCTByoqOCeHIv--Bv1P4FsgZ1ctM3T78i4";
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $API_KEY;

// Lire et décoder le prompt envoyé depuis JS
$input = json_decode(file_get_contents("php://input"), true);
$prompt = $input["prompt"] ?? "";

if (!$prompt) {
    echo json_encode(["reply" => "Prompt vide ou invalide"]);
    exit;
}

// Corps de la requête vers l'API Gemini
$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ]
];

// Préparation du contexte HTTP
$options = [
    "http" => [
        "method" => "POST",
        "header" => "Content-Type: application/json",
        "content" => json_encode($data)
    ]
];

$context = stream_context_create($options);
$response = @file_get_contents($url, false, $context);

// Si appel échoue
if ($response === false) {
    echo json_encode(["reply" => "Erreur lors de l'appel à Gemini"]);
    exit;
}

// Décodage de la réponse JSON
$result = json_decode($response, true);

// Vérifie si la réponse est bien structurée
if (isset($result["candidates"][0]["content"]["parts"][0]["text"])) {
    $reply = $result["candidates"][0]["content"]["parts"][0]["text"];
    echo json_encode(["reply" => $reply]);
} else {
    echo json_encode([
        "reply" => "Réponse inattendue de l'API.",
        "debug" => $result // utile pour débug
    ]);
}
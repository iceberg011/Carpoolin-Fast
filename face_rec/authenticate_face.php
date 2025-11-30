<?php


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    session_regenerate_id(true);

    error_log("authenticate_face.php called with POST: " . json_encode($_POST));

    $config_path = __DIR__ . '/config.php';
    if (!file_exists($config_path)) {
        error_log("Config file not found at: " . $config_path);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Config file not found']);
        exit;
    }
    require_once $config_path;

    if (!isset($_POST['user_id'])) {
        error_log("No user_id provided");
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'No user_id provided']);
        exit;
    }

    $user_id = (int)$_POST['user_id'];
    error_log("Authenticating user_id: " . $user_id);

    try {
        $db = config::getConnexion();
        if (!$db) {
            error_log("Database connection failed: config::getConnexion() returned null");
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Database connection failed']);
            exit;
        }

        $stmt = $db->prepare("SELECT prenom, nom, email, telephone, type_utilisateur, profile_image FROM utilisateur WHERE id_utilisateur = :id");
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
        $success = $stmt->execute();
        
        if (!$success) {
            $errorInfo = $stmt->errorInfo();
            error_log("Query execution failed for user_id: " . $user_id . " - Error: " . json_encode($errorInfo));
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Query execution failed: ' . json_encode($errorInfo)]);
            exit;
        }

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        error_log("Query result for user_id $user_id: " . json_encode($user));

        if ($user) {
            $_SESSION['user'] = [
                'id_utilisateur' => $user_id,
                'prenom' => $user['prenom'],
                'nom' => $user['nom'],
                'email' => $user['email'],
                'telephone' => $user['telephone'],
                'type_utilisateur' => $user['type_utilisateur'],
                'avatar_image' => $user['profile_image'] ?? '../assets/img/profile/default.jpg'
            ];
            error_log("User authenticated: " . $user_id);
            error_log("Session set: " . json_encode($_SESSION));

            $redirect = ($user['type_utilisateur'] === 'admin') ? '../dashboard/Dashboard.php' : '../01_landing_page.php';
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'redirect' => $redirect]);
        } else {
            error_log("User not found: " . $user_id);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'User not found']);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    error_log("Invalid request method: " . $_SERVER['REQUEST_METHOD']);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}


/*
require __DIR__ . "/config.php";
session_start();

error_log("authenticate_face.php called with POST: " . json_encode($_POST)); 

if (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
    try {
        $db = config::getConnexion();
        $stmt = $db->prepare("SELECT prenom, nom, email, telephone, type_utilisateur, profile_image FROM utilisateur WHERE id_utilisateur = :id");
        $stmt->execute(['id' => $user_id]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user'] = [
                'id_utilisateur' => $user['id_utilisateur'],
                'prenom' => $user['prenom'],
                'nom' => $user['nom'],
                'email' => $user['email'],
                'telephone' => $user['telephone'],
                'type_utilisateur' => $user['type_utilisateur'],
                'avatar_image' => $user['profile_image'] ?? '../assets/img/profile/default.jpg'
            ];
            $redirect = ($_SESSION['user']['type_utilisateur'] === 'admin') 
                ? '../dashboard/Dashboard.php' 
                : '../01_landing_page.php';
            echo json_encode(['success' => true, 'redirect' => $redirect]);
            //error_log("User authenticated: " . $user_id);
            //error_log("Session set: " . json_encode($_SESSION)); 
            //echo json_encode(['success' => true]);
        } else {
            error_log("User not found: " . $user_id); 
            echo json_encode(['success' => false, 'error' => 'User not found']);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage()); 
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
    
    
} else {
    error_log("No user ID provided");
    echo json_encode(['success' => false, 'error' => 'No user ID provided']);
}
exit;*/


?>
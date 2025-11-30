<?php
session_start();
include '../config.php';

function getPromotionsByUserId($idUser) {
    $db = config::getConnexion();
    $req = $db->prepare("
        SELECT p.*, o.description, o.nbre_point, p.type 
        FROM promotion p 
        JOIN offre o ON p.idOffre = o.id_offre 
        WHERE p.idUser = :idUser AND p.dateFIN >= CURDATE()
    ");
    $req->execute(['idUser' => $idUser]);
    return $req->fetchAll();
}

function extractPercentage($description) {
    preg_match('/(\d+)%/', $description, $matches);
    return isset($matches[1]) ? (int)$matches[1] : 0;
}

function applyPromotionDiscount($price, $promotion) {
    if ($promotion['type'] === 'reduction') {
        $percentage = extractPercentage($promotion['description']);
        if ($percentage > 0) {
            $discount = ($percentage / 100) * $price;
            return $price - $discount;
        }
    }
    return $price;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['id_utilisateur'] ?? null;
    $ridePrice = $_POST['ride_price'] ?? 0;
    $driverId = $_POST['driver_id'] ?? null;

    if ($userId && $ridePrice && $driverId) {
        // Get user's active promotions
        $promotions = getPromotionsByUserId($userId);
        $finalPrice = (float)$ridePrice;

        // Apply the first valid reduction promotion
        foreach ($promotions as $promotion) {
            if ($promotion['type'] === 'reduction') {
                $finalPrice = applyPromotionDiscount($finalPrice, $promotion);
                break; // Apply only the first reduction promotion
            }
        }

        // Save the booking (example: insert into a bookings table)
        $db = config::getConnexion();
        $req = $db->prepare("
            INSERT INTO bookings (user_id, driver_id, original_price, final_price, booking_date)
            VALUES (:user_id, :driver_id, :original_price, :final_price, NOW())
        ");
        $req->execute([
            'user_id' => $userId,
            'driver_id' => $driverId,
            'original_price' => $ridePrice,
            'final_price' => $finalPrice
        ]);

        // Redirect back with success message
        $_SESSION['booking_msg'] = "Ride booked successfully! Final price: $$finalPrice";
        header("Location: indexFront.php");
        exit;
    } else {
        $_SESSION['booking_msg'] = "Error: Missing required information.";
        header("Location: indexFront.php");
        exit;
    }
}
?>
<?php
/**
 * Vérifie la connexion à la base de données
 */
function checkDatabaseConnection($db) {
    if (!$db instanceof PDO) {
        file_put_contents('debug.log', "Erreur : Connexion PDO non valide\n", FILE_APPEND);
        return false;
    }
    return true;
}

/**
 * Récupère un utilisateur par son ID
 */
function getUtilisateurById($id, $db) {
    if (!checkDatabaseConnection($db)) return null;
    try {
        $req = $db->prepare("SELECT * FROM utilisateur WHERE id_utilisateur = :id");
        $req->execute(['id' => $id]);
        return $req->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        file_put_contents('debug.log', "Erreur getUtilisateurById: " . $e->getMessage() . "\n", FILE_APPEND);
        return null;
    }
}

/**
 * Récupère toutes les offres
 */
function getAllOffres($db) {
    if (!checkDatabaseConnection($db)) return [];
    try {
        return $db->query("SELECT * FROM offre")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        file_put_contents('debug.log', "Erreur getAllOffres: " . $e->getMessage() . "\n", FILE_APPEND);
        return [];
    }
}

/**
 * Récupère une offre par son ID
 */
function getOffreById($idOffre, $db) {
    if (!checkDatabaseConnection($db)) return null;
    try {
        $req = $db->prepare("SELECT * FROM offre WHERE id_offre = :id");
        $req->execute(['id' => $idOffre]);
        return $req->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        file_put_contents('debug.log', "Erreur getOffreById: " . $e->getMessage() . "\n", FILE_APPEND);
        return null;
    }
}

/**
 * Ajoute une promotion
 */
function ajouterPromotion($idUser, $idOffre, $db) {
    if (!checkDatabaseConnection($db)) return false;
    try {
        $req = $db->prepare("INSERT INTO promotion (idUser, idOffre, dateDEB, dateFIN) VALUES (:idUser, :idOffre, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 MONTH))");
        return $req->execute([
            'idUser' => $idUser,
            'idOffre' => $idOffre
        ]);
    } catch (Exception $e) {
        file_put_contents('debug.log', "Erreur ajouterPromotion: " . $e->getMessage() . "\n", FILE_APPEND);
        return false;
    }
}

/**
 * Diminue les points d'un utilisateur
 */
function diminuerPointsUtilisateur($idUser, $pointsASoustraire, $db) {
    if (!checkDatabaseConnection($db)) return false;
    try {
        $req = $db->prepare("UPDATE utilisateur SET UserPoints = UserPoints - :pts WHERE id_utilisateur = :id");
        return $req->execute([
            'pts' => $pointsASoustraire,
            'id' => $idUser
        ]);
    } catch (Exception $e) {
        file_put_contents('debug.log', "Erreur diminuerPointsUtilisateur: " . $e->getMessage() . "\n", FILE_APPEND);
        return false;
    }
}

/**
 * Récupère les promotions actives d'un utilisateur
 */
function getPromotionsByUserId($idUser, $db) {
    if (!checkDatabaseConnection($db)) return [];
    try {
        $stmt = $db->prepare("
            SELECT p.*, o.description, o.nbre_point, o.type 
            FROM promotion p 
            JOIN offre o ON p.idOffre = o.id_offre 
            WHERE p.idUser = :idUser AND p.dateFIN >= CURDATE()
        ");
        $stmt->execute(['idUser' => $idUser]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        file_put_contents('debug.log', "Erreur getPromotionsByUserId: " . $e->getMessage() . "\n", FILE_APPEND);
        return [];
    }
}

/**
 * Extrait le pourcentage de réduction
 */
function extractPercentage($description) {
    preg_match('/(\d+)%|(\d+)\s*(?:pour\s*cent|percent)/i', $description, $matches);
    return isset($matches[1]) ? (int)$matches[1] : (isset($matches[2]) ? (int)$matches[2] : 0);
}

/**
 * Applique une réduction au prix
 */
function applyPromotionDiscount($price, $promotions) {
    foreach ($promotions as $promotion) {
        if ($promotion['type'] === 'reduction') {
            $percentage = extractPercentage($promotion['description']);
            if ($percentage > 0) {
                $discount = ($percentage / 100) * $price;
                return ['finalPrice' => $price - $discount, 'promotionId' => $promotion['idPromo']];
            }
        }
    }
    return ['finalPrice' => $price, 'promotionId' => null];
}
?>
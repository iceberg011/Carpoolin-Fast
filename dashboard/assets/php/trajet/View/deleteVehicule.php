<?php
include_once '../Controller/VehiculeC.php';

$vehiculeC = new VehiculeC();

// Récupérer l'ID du véhicule à supprimer
$id_vehicule = $_GET['id'] ?? null;
if (!$id_vehicule) {
    header('Location: listVehicules.php');
    exit;
}

// Traitement de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $result = $vehiculeC->supprimerVehicule($id_vehicule);
        
        if ($result) {
            $_SESSION['message'] = "Véhicule supprimé avec succès";
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression du véhicule";
        }
        
        header('Location: listVehicules.php');
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Récupérer les infos du véhicule pour affichage
$vehicule = $vehiculeC->getVehiculeById($id_vehicule);
if (!$vehicule) {
    header('Location: listVehicules.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un Véhicule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">
        <h2>Supprimer le véhicule</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger mt-3">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Confirmer la suppression</h5>
                <p class="card-text">
                    Êtes-vous sûr de vouloir supprimer ce véhicule?<br>
                    <strong>Marque:</strong> <?= htmlspecialchars($vehicule['marque']) ?><br>
                    <strong>Modèle:</strong> <?= htmlspecialchars($vehicule['modele']) ?><br>
                    <strong>Plaque:</strong> <?= htmlspecialchars($vehicule['plaque_immatriculation']) ?>
                </p>
                
                <form method="POST">
                    <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
                    <a href="listVehicules.php" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
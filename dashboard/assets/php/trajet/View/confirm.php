<?php
// Si on clique sur "Confirmer", on insère dans la base
if (isset($_POST['confirmer'])) {
    include_once '../controller/TrajetC.php';

    $trajetC = new TrajetC();
    $trajetC->ajouterTrajetDepuisFormulaire($_POST);

    header("Location: list.php");
    exit;
}



// Sinon on affiche les données pour confirmation
$data = $_POST;
include_once '../config.php';

try {
    $db = config::getConnexion();

    // 🔹 Récupérer le nom/prénom du conducteur
    $stmtConducteur = $db->prepare("
        SELECT u.nom, u.prenom 
        FROM covoitureur c 
        JOIN utilisateur u ON c.id_utilisateur = u.id_utilisateur 
        WHERE c.id_covoitureur = :id_conducteur
    ");
    $stmtConducteur->bindParam(':id_conducteur', $data['id_conducteur']);
    $stmtConducteur->execute();
    $conducteur = $stmtConducteur->fetch();

    // 🔹 Récupérer marque/modèle du véhicule
    $stmtVehicule = $db->prepare("
        SELECT marque, modele 
        FROM vehicule 
        WHERE id_vehicule = :id_vehicule
    ");
    $stmtVehicule->bindParam(':id_vehicule', $data['id_vehicule']);
    $stmtVehicule->execute();
    $vehicule = $stmtVehicule->fetch();

} catch (Exception $e) {
    die('Erreur lors de la récupération des infos : ' . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmer le trajet</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            padding: 30px;
        }

        .confirmation-box {
            background: white;
            padding: 25px;
            max-width: 600px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            text-align: center;
        }

        .info {
            margin-bottom: 15px;
        }

        .info strong {
            display: inline-block;
            width: 200px;
        }

        form {
            display: flex;
            justify-content: space-between;
        }

        button {
            padding: 10px 20px;
            margin-top: 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .confirm {
            background-color: #28a745;
            color: white;
        }

        .back {
            background-color: #ccc;
        }
    </style>
</head>
<body>

<div class="confirmation-box">
    <h2>Confirmation du trajet</h2>

    <div class="info"><strong>Conducteur :</strong> <?= htmlspecialchars($conducteur['prenom'] . ' ' . $conducteur['nom']) ?></div>
<div class="info"><strong>Véhicule :</strong> <?= htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']) ?></div>

    <div class="info"><strong>Départ :</strong> <?= htmlspecialchars($data['lieu_depart']) ?></div>
    <div class="info"><strong>Arrivée :</strong> <?= htmlspecialchars($data['lieu_arrivee']) ?></div>
    <div class="info"><strong>Départ prévu :</strong> <?= htmlspecialchars($data['date_heure_depart']) ?></div>
    <div class="info"><strong>Arrivée prévue :</strong> <?= htmlspecialchars($data['date_heure_arrivee_prevue']) ?></div>
    <div class="info"><strong>Places dispo :</strong> <?= htmlspecialchars($data['nb_places_disponibles']) ?></div>
    <div class="info"><strong>Prix par place :</strong> <?= htmlspecialchars($data['prix_par_place']) ?> €</div>
    <div class="info"><strong>Statut :</strong> <?= htmlspecialchars($data['statut']) ?></div>

    <form method="POST">
        <?php foreach ($data as $key => $value): ?>
            <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
        <?php endforeach; ?>

        <button type="submit" name="confirmer" class="confirm">✅ Confirmer</button>
        <button type="button" class="back" onclick="history.back();">❌ Annuler</button>
    </form>
</div>

</body>
</html>

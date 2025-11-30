<?php
include_once 'dashboard/assets/php/reclamation/config.php';

try {
    $db = config::getConnexion();

    $sql = "SELECT r.id_reclamation, r.type_reclamation, r.description, r.date_reclamation,
                   s.statut, s.commentaire, s.date_mise_a_jour
            FROM reclamation r
            LEFT JOIN statut_reclamation s ON r.id_reclamation = s.id_reclamation
            ORDER BY r.date_reclamation DESC";

    $stmt = $db->query($sql);
    $reclamations = $stmt->fetchAll();

} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mes Réclamations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .reclamation {
            background: #fff;
            padding: 20px;
            margin: 20px auto;
            max-width: 700px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #4caf50;
        }

        .reclamation h3 {
            margin-top: 0;
            color: #4caf50;
        }

        .statut {
            font-weight: bold;
            margin-top: 10px;
        }

        .reponse {
            background: #e8f5e9;
            padding: 15px;
            border-left: 4px solid #2e7d32;
            margin-top: 15px;
            border-radius: 5px;
        }

        .attente {
            color: #999;
            font-style: italic;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <h1>Mes Réclamations</h1>

    <?php foreach ($reclamations as $rec): ?>
        <div class="reclamation">
            <h3>
                <?= $rec['type_reclamation'] ?>
            </h3>
            <p><strong>Description :</strong>
                <?= nl2br($rec['description']) ?>
            </p>
            <p><strong>Date :</strong>
                <?= $rec['date_reclamation'] ?>
            </p>
            <p class="statut">Statut :
                <?= $rec['statut'] ?? 'Non traité' ?>
            </p>

            <?php if (!empty($rec['commentaire'])): ?>
                <div class="reponse">
                    <strong>Réponse de l'administration :</strong><br>
                    <?= nl2br($rec['commentaire']) ?><br>
                    <small>Répondu le
                        <?= $rec['date_mise_a_jour'] ?>
                    </small>
                </div>
            <?php else: ?>
                <p class="attente">En attente de réponse de l'administration...</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

</body>

</html>
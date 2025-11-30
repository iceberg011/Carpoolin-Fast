<?php
include_once "dashboard/assets/php/trajet/Controller/CommandeC.php";
include_once "dashboard/assets/php/trajet/Controller/TrajetC.php";
include_once "dashboard/assets/php/trajet/model/Commande.php";

$commandeC = new CommandeC();
$trajetC = new TrajetC();

// Vérification de l'ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: reservation.php?error=invalid_id");
    exit();
}

$id_commande = (int)$_GET['id'];

// Vérification de l'existence de la commande
$commandeData = $commandeC->getCommande($id_commande);
if (!$commandeData) {
    header("Location: reservation.php?error=commande_not_found");
    exit();
}

// Récupération des trajets disponibles
$trajets = $trajetC->ListeTrajets();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $commande = new Commande(
            $_POST['id_trajet'],
            $_POST['id_utilisateur'],
            $_POST['nb_places_reservees'],
            $_POST['statut_paiement']
        );
        $commande->setIdCommande($id_commande);
        
        $result = $commandeC->updateCommande($id_commande, $commande);
        
        if ($result['success']) {
            header("Location: reservation.php?success=update_ok");
            exit();
        } else {
            $error = $result['message'];
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Réservation</title>
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #95a5a6;
            --danger-color: #e74c3c;
            --success-color: #2ecc71;
            --text-color: #333;
            --light-gray: #f5f5f5;
            --white: #ffffff;
            --border-color: #ddd;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: var(--light-gray);
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        
        h1 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        form {
            margin-top: 20px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-color);
        }
        
        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 40px;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 40px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-secondary {
            background-color: var(--secondary-color);
            color: var(--white);
        }
        
        .btn-secondary:hover {
            background-color: #7f8c8d;
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: var(--white);
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn {
                width: 100%;
            }
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .container {
            animation: fadeIn 0.4s ease-out;
        }
        
        /* Style pour les options du select */
        select option {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        
        /* Style spécifique pour les longues options de trajet */
        select option {
            white-space: normal;
            padding: 8px 12px;
            line-height: 1.4;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Modifier Réservation #<?= htmlspecialchars($id_commande) ?></h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="id_commande" value="<?= htmlspecialchars($id_commande) ?>">
            
            <div class="form-group">
                <label for="id_trajet">Trajet:</label>
                <select id="id_trajet" name="id_trajet" required>
                    <?php foreach ($trajets as $trajet): ?>
                        <option value="<?= $trajet['id_trajet'] ?>"
                            <?= $trajet['id_trajet'] == $commandeData['id_trajet'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars(
                                $trajet['lieu_depart'] . ' → ' . $trajet['lieu_arrivee'] . 
                                ' (' . date('d/m/Y H:i', strtotime($trajet['date_heure_depart'])) . 
                                ', Places: ' . ($trajet['nb_places_disponibles_max'] - $trajet['nb_places_disponibles']) . 
                                '/' . $trajet['nb_places_disponibles_max'] . 
                                ', Prix: ' . number_format($trajet['prix_par_place'], 2) . '€)'
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="id_utilisateur">ID Utilisateur:</label>
                <input type="number" id="id_utilisateur" name="id_utilisateur" 
                       value="<?= htmlspecialchars($commandeData['id_utilisateur']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="nb_places_reservees">Nombre de places:</label>
                <input type="number" id="nb_places_reservees" name="nb_places_reservees" 
                       value="<?= htmlspecialchars($commandeData['nb_places_reservees']) ?>" required min="1">
            </div>
            
            <div class="form-group">
                <label for="statut_paiement">Statut paiement:</label>
                <select id="statut_paiement" name="statut_paiement" required>
                    <option value="en attente" <?= $commandeData['statut_paiement'] == 'en attente' ? 'selected' : '' ?>>En attente</option>
                    <option value="payé" <?= $commandeData['statut_paiement'] == 'payé' ? 'selected' : '' ?>>Payé</option>
                    <option value="remboursé" <?= $commandeData['statut_paiement'] == 'remboursé' ? 'selected' : '' ?>>Remboursé</option>
                    <option value="échoué" <?= $commandeData['statut_paiement'] == 'échoué' ? 'selected' : '' ?>>Échoué</option>
                </select>
            </div>
            
            <div class="form-actions">
                <a href="reservation.php" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</body>
</html>
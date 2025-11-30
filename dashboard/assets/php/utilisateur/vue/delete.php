<?php
include '../controller/utilisateurP.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

try {
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = (int)$_GET['id'];
        $pc = new utilisateurP();
        $success = $pc->supprimer($id); // Assuming supprimer returns true on success
        if ($success) {
            header("Location: listeutilisateur.php?page=$page&success=1");
        } else {
            header("Location: listeutilisateur.php?page=$page&error=1");
        }
    } else {
        header("Location: listeutilisateur.php?page=$page&error=1");
    }
} catch (Exception $e) {
    header("Location: listeutilisateur.php?page=$page&error=1");
}
exit();
?>
<?php
include_once '../config.php';
include_once '../controller/NotificationController.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $controller = new ReclamationController();
    $controller->supprimerReclamation($id);

    header('Location: notifications.php');
    exit();
} else {
    header('Location: vue/notifications.php');
    exit();
}
?>
<?php
require_once __DIR__ . '/../controllers/contactosController.php';

$controller = new ContactosController();
$id = $_GET['id'] ?? null;

if ($id) {
    if ($controller->eliminar($id)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error al eliminar el contacto.";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
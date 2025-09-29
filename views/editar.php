<?php
require_once __DIR__ . '/../controllers/contactosController.php';

$controller = new ContactosController();
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit();
}

// Obtener el contacto actual
$contacto = $controller->obtenerPorId($id);

// Si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $correo = $_POST['correo'];

    if ($controller->editar($id, $nombre, $telefono, $direccion, $correo)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Error al actualizar el contacto.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Contacto</title>
    <style>
        form { width: 400px; margin: 50px auto; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px; width: 100%; background: orange; color: white; border: none; cursor: pointer; }
        a { display: block; text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">✏ Editar contacto</h2>

    <?php if (!empty($error)) : ?>
        <p style="color:red; text-align:center;"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $contacto['nombre'] ?>" required>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="<?= $contacto['telefono'] ?>" required>

        <label>Dirección:</label>
        <input type="text" name="direccion" value="<?= $contacto['direccion'] ?>">

        <label>Correo:</label>
        <input type="email" name="correo" value="<?= $contacto['correo'] ?>">

        <button type="submit">Actualizar</button>
    </form>

    <a href="index.php">⬅ Volver a la lista</a>
</body>
</html>
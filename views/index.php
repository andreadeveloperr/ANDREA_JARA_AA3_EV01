<?php
require_once __DIR__ . '/../controllers/contactosController.php';

$controller = new ContactosController();
$contactos = $controller->index();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Contactos</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f4f4f4; }
        a { text-decoration: none; padding: 5px 10px; border-radius: 4px; }
        .btn-crear { background: green; color: white; }
        .btn-editar { background: orange; color: white; }
        .btn-eliminar { background: red; color: white; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Agenda de Contactos</h2>
    <div style="text-align:center; margin-bottom:15px;">
        <a href="crear.php" class="btn-crear">Crear nuevo contacto</a>
    </div>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($contactos as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= $c['nombre'] ?></td>
            <td><?= $c['telefono'] ?></td>
            <td><?= $c['direccion'] ?></td>
            <td><?= $c['correo'] ?></td>
            <td>
                <a href="editar.php?id=<?= $c['id'] ?>" class="btn-editar">✏ Editar</a>
                <a href="eliminar.php?id=<?= $c['id'] ?>" class="btn-eliminar" 
                   onclick="return confirm('¿Seguro que deseas eliminar este contacto?')">🗑 Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
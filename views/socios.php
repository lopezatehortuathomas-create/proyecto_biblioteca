<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Gestión de Socios</title>
</head>
<body>
    <h1>Socios</h1>
    <form action="index.php?action=guardar" method="POST">
        <input type="hidden" name="tabla" value="socios">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="correo" placeholder="Correo" required>
        <input type="text" name="telefono" placeholder="Teléfono">
        <button type="submit">Guardar</button>
    </form>

    <table>
        <tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Acciones</th></tr>
        <?php while($r = $datos->fetch_assoc()): ?>
        <tr>
            <td><?= $r['id_socio'] ?></td>
            <td><?= $r['nombre'] ?></td>
            <td><?= $r['correo'] ?></td>
            <td>
                <a href="index.php?action=eliminar&tabla=socios&id=<?= $r['id_socio'] ?>" style="color:red;">Eliminar</a> | 
                <a href="index.php?action=editar&tabla=socios&id=<?= $r['id_socio'] ?>" style="color:blue;">Editar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="index.php?action=menu">Volver al Menú</a>
</body>
</html>
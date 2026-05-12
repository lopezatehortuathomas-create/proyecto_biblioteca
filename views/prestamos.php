<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Gestión de Préstamos</title>
</head>
<body>
    <h1>Préstamos</h1>
    <form action="index.php?action=guardar" method="POST">
        <input type="hidden" name="tabla" value="prestamos">
        <input type="number" name="id_libro" placeholder="ID Libro" required>
        <input type="number" name="id_socio" placeholder="ID Socio" required>
        <input type="number" name="id_empleado" placeholder="ID Empleado" required>
        <input type="date" name="fecha_prestamo" required>
        <button type="submit">Guardar</button>
    </form>

    <table>
        <tr><th>ID</th><th>ID Libro</th><th>Fecha</th><th>Acciones</th></tr>
        <?php while($r = $datos->fetch_assoc()): ?>
        <tr>
            <td><?= $r['id_prestamo'] ?></td>
            <td><?= $r['id_libro'] ?></td>
            <td><?= $r['fecha_prestamo'] ?></td>
            <td>
                <a href="index.php?action=eliminar&tabla=prestamos&id=<?= $r['id_prestamo'] ?>" style="color:red;">Eliminar</a> | 
                <a href="index.php?action=editar&tabla=prestamos&id=<?= $r['id_prestamo'] ?>" style="color:blue;">Editar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="index.php?action=menu">Volver al Menú</a>
</body>
</html>
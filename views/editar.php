<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Editar <?= ucfirst($tabla) ?></title>
</head>
<body>
    <h1>Editar <?= ucfirst(substr($tabla, 0, -1)) ?></h1>

    <form action="index.php?action=update" method="POST">
        <input type="hidden" name="tabla" value="<?= $tabla ?>">
        <input type="hidden" name="id_columna" value="<?= $id_col ?>">
        <input type="hidden" name="id_valor" value="<?= $id ?>">

        <?php if($tabla == "libros"): ?>
            <label>Título:</label>
            <input type="text" name="titulo" value="<?= $registro['titulo'] ?>" required>
            <label>Autor:</label>
            <input type="text" name="autor" value="<?= $registro['autor'] ?>">
            <label>Género:</label>
            <input type="text" name="genero" value="<?= $registro['genero'] ?>">

        <?php elseif($tabla == "socios"): ?>
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= $registro['nombre'] ?>" required>
            <label>Correo:</label>
            <input type="email" name="correo" value="<?= $registro['correo'] ?>">
            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?= $registro['telefono'] ?>">

        <?php elseif($tabla == "empleados"): ?>
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= $registro['nombre'] ?>" required>
            <label>Cargo:</label>
            <input type="text" name="cargo" value="<?= $registro['cargo'] ?>">

        <?php elseif($tabla == "prestamos"): ?>
            <label>ID Libro:</label>
            <input type="number" name="id_libro" value="<?= $registro['id_libro'] ?>">
            <label>ID Socio:</label>
            <input type="number" name="id_socio" value="<?= $registro['id_socio'] ?>">
            <label>Fecha Préstamo:</label>
            <input type="date" name="fecha_prestamo" value="<?= $registro['fecha_prestamo'] ?>">
        <?php endif; ?>

        <br><br>
        <button type="submit">Guardar Cambios</button>
        <a href="index.php?action=listar&tabla=<?= $tabla ?>">Cancelar</a>
    </form>
</body>
</html>
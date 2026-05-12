<h1>Gestión de Libros</h1>
<form action="index.php?action=guardar" method="POST">
    <input type="hidden" name="tabla" value="libros">
    <input type="text" name="titulo" placeholder="Título" required>
    <input type="text" name="autor" placeholder="Autor">
    <button type="submit">Guardar</button>
</form>

<table>
    <tr><th>ID</th><th>Título</th><th>Acciones</th></tr>
    <?php while($row = $datos->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id_libro'] ?></td>
        <td><?= $row['titulo'] ?></td>
        <td>
            <a href="index.php?action=eliminar&tabla=libros&id=<?= $row['id_libro'] ?>">Eliminar</a> |
            <a href="index.php?action=editar&tabla=libros&id=<?= $row['id_libro'] ?>">Editar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<a href="index.php?action=menu">Volver</a>
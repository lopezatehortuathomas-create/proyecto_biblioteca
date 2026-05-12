<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login de Usuario</title>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <form action="../validar.php" method="POST">
        <input type="text" name="usuario" placeholder="Tu usuario" required>
        <br><br>
        <input type="password" name="password" placeholder="Tu contraseña" required>
        <br><br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>
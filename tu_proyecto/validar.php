<?php
// validar.php
require_once "config/Conexion.php";
$conn = Conexion::conectar();

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Consulta simple (en un sistema real se recomienda password_hash)
$sql = "SELECT * FROM usuarios WHERE nombre_usuario = '$usuario' AND clave = '$password'";
$res = $conn->query($sql);

if ($res->num_rows > 0) {
    header("Location: index.php?action=menu");
} else {
    echo "Usuario o contraseña incorrectos. <a href='index.php'>Volver</a>";
}
?>
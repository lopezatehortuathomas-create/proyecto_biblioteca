<?php
require_once "controllers/BibliotecaController.php";
$controller = new BibliotecaController();

$action = $_GET['action'] ?? 'menu';

if ($action == 'menu') {
    require_once "views/menu.php";
} elseif ($action == 'listar') {
    $controller->index($_GET['tabla']);
} elseif ($action == 'guardar') {
    $controller->crear();
} elseif ($action == 'eliminar') {
    $controller->borrar();
} elseif ($action == 'editar') {
    $controller->editarForm();
} elseif ($action == 'update') {
    $controller->update();
}
?>
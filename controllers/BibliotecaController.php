<?php
require_once "models/CrudModel.php";

class BibliotecaController {
    private $modelo;

    public function __construct() {
        $this->modelo = new CrudModel();
    }

    public function index($tabla) {
        $datos = $this->modelo->listar($tabla);
        require_once "views/$tabla.php";
    }

    public function crear() {
        $tabla = $_POST['tabla'];
        unset($_POST['tabla']);
        $this->modelo->guardar($tabla, $_POST);
        header("Location: index.php?action=listar&tabla=$tabla");
    }

    public function borrar() {
        $tabla = $_GET['tabla'];
        $id = $_GET['id'];
        $columna = $this->getColId($tabla);
        $this->modelo->eliminar($tabla, $columna, $id);
        header("Location: index.php?action=listar&tabla=$tabla");
    }

    public function editarForm() {
        $tabla = $_GET['tabla'];
        $id = $_GET['id'];
        $id_col = $this->getColId($tabla);
        $registro = $this->modelo->obtenerPorId($tabla, $id_col, $id);
        require_once "views/editar.php";
    }

    public function update() {
        $tabla = $_POST['tabla'];
        $id_col = $_POST['id_columna'];
        $id_val = $_POST['id_valor'];
        
        unset($_POST['tabla'], $_POST['id_columna'], $_POST['id_valor']);
        
        $this->modelo->actualizar($tabla, $id_col, $id_val, $_POST);
        header("Location: index.php?action=listar&tabla=$tabla");
    }

    private function getColId($tabla) {
        $ids = ["libros"=>"id_libro", "socios"=>"id_socio", "empleados"=>"id_empleado", "prestamos"=>"id_prestamo"];
        return $ids[$tabla];
    }
}
?>
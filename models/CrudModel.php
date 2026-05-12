<?php
require_once "config/Conexion.php";

class CrudModel {
    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public function listar($tabla) {
        return $this->db->query("SELECT * FROM $tabla");
    }

    public function obtenerPorId($tabla, $columnaId, $id) {
        $res = $this->db->query("SELECT * FROM $tabla WHERE $columnaId = '$id'");
        return $res->fetch_assoc();
    }

    public function guardar($tabla, $datos) {
        $campos = implode(", ", array_keys($datos));
        $valores = implode("', '", array_values($datos));
        return $this->db->query("INSERT INTO $tabla ($campos) VALUES ('$valores')");
    }

    public function actualizar($tabla, $id_col, $id_val, $datos) {
        $sets = [];
        foreach ($datos as $key => $value) {
            $sets[] = "$key = '$value'";
        }
        $sql = "UPDATE $tabla SET " . implode(", ", $sets) . " WHERE $id_col = '$id_val'";
        return $this->db->query($sql);
    }

    public function eliminar($tabla, $columnaId, $id) {
        return $this->db->query("DELETE FROM $tabla WHERE $columnaId = '$id'");
    }
}
?>
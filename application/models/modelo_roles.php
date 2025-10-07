<?php
class Modelo_roles extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function listarRol() {
        $consulta = $this->db->query("SELECT * FROM roles");
        return $consulta->result();
    }

    public function adicionarRol($nombreRol, $descripcion) {
        $consulta = $this->db->query("INSERT INTO roles VALUES (NULL, '$nombreRol', '$descripcion')");
        return true;
    }

    public function eliminarRol($idRol) {
        $consulta = $this->db->query("DELETE FROM roles WHERE idRol = $idRol");
        return true;
    }

    public function editarRol($idRol, $editar = "NULL", $nombreRol = "NULL", $descripcion = "NULL") {
        if ($editar == "NULL") {
            $consulta = $this->db->query("SELECT * FROM roles WHERE idRol = $idRol");
            return $consulta->result();
        } else {
            $consulta = $this->db->query("
                UPDATE roles SET
                nombreRol = '$nombreRol',
                descripcion = '$descripcion'
                WHERE idRol = $idRol
            ");
            return true;
        }
    }
}
?>
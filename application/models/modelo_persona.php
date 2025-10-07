<?php
class Modelo_persona extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function listarPersonas() {
        //$consulta = $this->db->query("SELECT * FROM persona");
        $consulta = $this->db->query("SELECT persona.*, roles.nombreRol FROM persona LEFT JOIN roles ON persona.idRol = roles.idRol");

        return $consulta->result();
    
    }

    public function adicionarPersona($nombre, $paterno, $materno, $ci, $celular, $usuario, $password, $idRol) {
        $consulta = $this->db->query("INSERT INTO persona VALUES (NULL, '$nombre', '$paterno', '$materno', '$ci', '$celular', '$usuario', '$password', $idRol)");
        return true;
    }
    

    public function eliminarPersona($idPersona) {
        $consulta = $this->db->query("DELETE FROM persona WHERE idPersona = $idPersona");
        return true;
    }

    public function editar($idPersona, $editar = "NULL", $nombre = "NULL", $paterno = "NULL", $materno = "NULL", $ci = "NULL", $celular = "NULL", $usuario = "NULL", $password = "NULL", $idRol = "NULL") {
        if ($editar == "NULL") {
            $consulta = $this->db->query("SELECT * FROM persona WHERE idPersona = $idPersona");
            return $consulta->result();
        } else {
            $consulta = $this->db->query("
                UPDATE persona SET
                    nombre = '$nombre',
                    paterno = '$paterno',
                    materno = '$materno',
                    ci = '$ci',
                    celular = '$celular',
                    usuario = '$usuario',
                    password = '$password',
                    idRol = $idRol
                WHERE idPersona = $idPersona
            ");
            return true;
        }    }    }
?>
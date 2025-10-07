<?php
class Modelo_contacto extends CI_Model{
    public function __construct(){
        parent::__construct();
        $this->load->database();

       
    }

    public function listarContacto(){
        $consulta=$this->db->query("SELECT * FROM contacto");
        return $consulta->result();    
    }
    public function adicionar($nombre,$telefono,$gmail){
       //print_r($this->input->post());die();
         $consulta=$this->db->query("INSERT INTO contacto VALUE (NULL,'$nombre','$telefono','$gmail')");
        return true;
    }
    public function eliminarContacto($idContacto){
        $eliminarContacto=$this->db->query("DELETE FROM contacto WHERE idContacto=$idContacto");
        return true;
 
    } 
    public function editar($idContacto, $editar="NULL", $nombre="NULL",$telefono="NULL",$correo="NULL" ){
        if($editar=="NULL"){
            $consulta=$this->db->query("SELECT * FROM contacto WHERE idContacto = $idContacto ");
            return $consulta->result();
        }else{
            $consulta=$this->db->query("
            UPDATE contacto set
            nombre='$nombre',
            telefono='$telefono',
            correo='$correo'
            
            

            where idContacto = '$idContacto';
            ");
            return true;
        }
}
}
?>

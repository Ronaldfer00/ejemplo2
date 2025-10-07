<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Controlador_contacto extends CI_Controller {
    public function __construct(){
        parent::__construct();
        $this->load->helper("url");
        $this->load->model("modelo_contacto");

        $this->load->library("fpdf/fpdf");
        define('FPDF_FONPATH',BASEPATH.'/libraries/fpdf/font/');
    }
    public function index(){
        $this->load->view('vista_contacto');
    }
    public function principal(){
        $data["ver"]=$this->modelo_contacto->listarContacto();
        $this->load->view('contacto/vista_principal',$data);
    }
    public function adicionar(){
        $adicionar=$this->modelo_contacto->adicionar( 
        $this->input->post("nombre"),
        $this->input->post("gmail"),
        $this->input->post("telefono")
    );
        redirect(base_url('controlador_contacto/principal'));
    }
    public function eliminar($idContacto){
        //print_r($idContacto);
        $this->modelo_contacto->eliminarContacto($idContacto);
        redirect(base_url('controlador_contacto/principal'));
    }
    public function editar($idContacto){
        //print_r($idContacto);
        if(is_numeric("$idContacto")){
        $data["Datos"]=$this->modelo_contacto->editar($idContacto);
         //print_r($data);die();
        $this->load->view('contacto/vistaeditar_contactos',$data);

        if($this->input->post("editar")){
            $modificar=$this->modelo_contacto->editar(
                $idContacto,
                $this->input->post("editar"),
                $this->input->post("nombre"),
                $this->input->post("telefono"),
                $this->input->post("gmail")
            );
            redirect(base_url('controlador_contacto/principal'));
        }
    
    } 
}   
public function imprimir() {
    $datos['ver']=$this->modelo_contacto->listarContacto('');
    // Añadir una nueva página
    $this->fpdf->AddPage();
    
    // fuente para el encabezado
    $this->fpdf->SetFont('Arial', 'B', 24);
   
    $this->fpdf->Ln(5); // Salto de línea

    // fuente del título
    $this->fpdf->SetFont('Times', 'B', 20);
    $this->fpdf->SetTextColor(0, 0, 0); // Color negro
    $this->fpdf->SetXY(20, 30);
    
    $this->fpdf->Cell(0, 10, 'Listado de Contactos', 0, 1, 'C');
    $this->fpdf->Ln(10); // Salto de línea

    //  fuente 
    

    // Encabezados de 
    
    $this->fpdf->SetFillColor(255, 153, 0); 
    $this->fpdf->Cell(30, 10, 'id', 1, 0, 'C', true);
    $this->fpdf->Cell(40, 10, 'Nombre', 1, 0, 'C', true);
    $this->fpdf->Cell(80, 10, 'Correo ', 1, 0, 'C', true);
    $this->fpdf->Cell(30, 10, 'telefono ', 1, 1, 'C', true);

    // Datos

    
       /*
    }
    $contacts = [
        [$fila,$idContacto ,$nombre,$correo,$telefono ],
        
    ];
*/
    // Filas de contactos
    foreach($datos['ver']as $fila){
        $this->fpdf->Cell(30, 10, $fila->idContacto, 1);
        $this->fpdf->Cell(40, 10, $fila->nombre, 1);
        $this->fpdf->Cell(80, 10, $fila->correo, 1);
        $this->fpdf->Cell(30, 10, $fila->telefono, 1,1);

    }

    // Salida del PDF
    $this->fpdf->Output('Contacto', 'I');
    
    
}




}



   





<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Controlador_persona extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper("url");
        $this->load->model("modelo_persona");
        $this->load->model("modelo_roles");


        $this->load->library("fpdf/fpdf");
        define('FPDF_FONPATH',BASEPATH.'/libraries/fpdf/font/');
        
    }

    public function index() {
        $this->load->view('vista_persona');
        
        
    }

    public function principalpersona() {
        $data["ver"] = $this->modelo_persona->listarPersonas();
        $data["roles"] = $this->modelo_roles->listarRol();
        //print_r($data["ver"]);die();
        //print_r($data);
        $this->load->view('persona/vista_principalpersona', $data);
        //print_r($data);die();
        
    }

    public function adicionar() {
        $this->modelo_persona->adicionarPersona(
            $this->input->post("nombre"),
            $this->input->post("paterno"),
            $this->input->post("materno"),
            $this->input->post("ci"),
            $this->input->post("celular"),
            $this->input->post("usuario"),
            $this->input->post("password"),
            $this->input->post("idRol")
        );
        redirect(base_url('controlador_persona/principalpersona'));
    }

    public function eliminar($idPersona) {
        $this->modelo_persona->eliminarPersona($idPersona);
        redirect(base_url('controlador_persona/principalpersona'));
    }

    public function editar($idPersona) {
        if (is_numeric($idPersona)) {
            $data["Datos"] = $this->modelo_persona->editar($idPersona);
            $data["roles"] = $this->modelo_roles->listarRol();
            $this->load->view('persona/vistaeditar_persona', $data);//permite la edicion 

            if ($this->input->post("editar")) {//resive los datos y llama nueva mente a editar se actualizan lo sdatos 
                $this->modelo_persona->editar(
                    $idPersona,
                    $this->input->post("editar"),
                    $this->input->post("nombre"),
                    $this->input->post("paterno"),
                    $this->input->post("materno"),
                    $this->input->post("ci"),
                    $this->input->post("celular"),
                    $this->input->post("usuario"),
                    $this->input->post("password"),
                    $this->input->post("idRol")
                );
                redirect(base_url('controlador_persona/principalpersona'));//redirige
            }
        }
    }
    public function imprimir() {
        $datos['ver']=$this->modelo_persona->listarPersonas('');
        // Añadir una nueva página
        $this->fpdf->AddPage();
        
        // fuente para el encabezado
        $this->fpdf->SetFont('Arial', 'B', 15);
       
        $this->fpdf->Ln(5); // Salto de línea
    
        // fuente del título
        $this->fpdf->SetFont('Times', 'B', 15);
        $this->fpdf->SetTextColor(0, 0, 0); // Color negro
        $this->fpdf->SetXY(20, 30);
        
        $this->fpdf->Cell(0, 10, 'Listado de Personas', 0, 1, 'C');
        $this->fpdf->Ln(5); // Salto de línea
    
        //  fuente 
        
    
        // Encabezados de 
        
        $this->fpdf->SetFillColor(255, 153, 0); 
        $this->fpdf->Cell(25, 10, 'idPersona', 1, 0, 'L', true);
        $this->fpdf->Cell(25, 10, 'Nombre', 1, 0, 'L', true);
        $this->fpdf->Cell(20, 10, 'Paterno ', 1, 0, 'L', true);
        $this->fpdf->Cell(25, 10, 'Materno', 1, 0, 'L', true);
        $this->fpdf->Cell(20, 10, 'ci', 1, 0, 'L', true);
        $this->fpdf->Cell(25, 10, 'Celular ', 1, 0, 'L', true);
        $this->fpdf->Cell(20, 10, 'Usuario', 1, 0, 'L', true);
        $this->fpdf->Cell(25, 10, 'Password ', 1, 0, 'L', true);
        $this->fpdf->Cell(14, 10, 'idRol ', 1, 1, 'L', true);
    
        // Datos
    
        
           /*
        }
        $contacts = [
            [$fila,$idContacto ,$nombre,$correo,$telefono ],
            
        ];
    */
        // Filas de contactos
        foreach($datos['ver']as $fila){
            $this->fpdf->Cell(25, 10, $fila->idPersona, 1);
            $this->fpdf->Cell(25, 10, $fila->nombre, 1);
            $this->fpdf->Cell(20, 10, $fila->paterno, 1);
            $this->fpdf->Cell(25, 10, $fila->materno, 1);
            $this->fpdf->Cell(20, 10, $fila->ci, 1);
            $this->fpdf->Cell(25, 10, $fila->celular, 1);
            $this->fpdf->Cell(20, 10, $fila->usuario, 1);
            $this->fpdf->Cell(25, 10, $fila->password, 1);
            $this->fpdf->Cell(14, 10, $fila->idRol, 1,1);
    
        }
    
        // Salida del PDF
        $this->fpdf->Output('Contacto', 'I');
        
        
    }
}
?>
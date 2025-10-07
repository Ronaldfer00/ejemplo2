<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Controlador_roles extends CI_Controller { 
    public function __construct() {
        parent::__construct();
        $this->load->helper("url");
        $this->load->model("modelo_roles");

        $this->load->library("fpdf/fpdf");
        define('FPDF_FONPATH',BASEPATH.'/libraries/fpdf/font/');
    }

    public function index() {
        $this->load->view('vista_roles');
    }

    public function principal() {
        $data["ver"] = $this->modelo_roles->listarRol();
        $this->load->view('roles/vista_principalroles',$data);
    }

    public function adicionar() {
        $this->modelo_roles->adicionarRol(
            $this->input->post("nombreRol"),
            $this->input->post("descripcion")
        );
        redirect(base_url('controlador_roles/principal'));
    }

    public function eliminar($idRol) {
        $this->modelo_roles->eliminarRol($idRol);
        redirect(base_url('controlador_roles/principal'));
    }

    public function editarRol($idRol) {
        if (is_numeric($idRol)) {
            $data["Datos"] = $this->modelo_roles->editarRol($idRol);
            $this->load->view('roles/vistaeditar_roles', $data);

            if ($this->input->post("editar")) {
                $this->modelo_roles->editarRol(
                    $idRol,
                    $this->input->post("editar"),
                    $this->input->post("nombreRol"),
                    $this->input->post("descripcion")
                );
                redirect(base_url('controlador_roles/principal'));
            }
        }
    }

    public function imprimir() {
        $datos['ver']=$this->modelo_roles->listarRol();
        // Añadir una nueva página
        $this->fpdf->AddPage();
        
        // fuente para el encabezado
        $this->fpdf->SetFont('Arial', 'B', 24);
       
        $this->fpdf->Ln(5); // Salto de línea
    
        // fuente del título
        $this->fpdf->SetFont('Times', 'B', 20);
        $this->fpdf->SetTextColor(0, 0, 0); // Color negro
        $this->fpdf->SetXY(20, 30);
        
        $this->fpdf->Cell(0, 10, 'Listado de Roles', 0, 1, 'C');
        $this->fpdf->Ln(10); // Salto de línea
    
        //  fuente 
        
    
        // Encabezados de 
        
        $this->fpdf->SetFillColor(255, 153, 0); 
        $this->fpdf->Cell(30, 10, 'idRol', 1, 0, 'C', true);
        $this->fpdf->Cell(50, 10, 'NombreRol', 1, 0, 'C', true);
        $this->fpdf->Cell(80, 10, 'descripcion ', 1, 1, 'C', true);
        
    
        // Datos
    
        
           /*
        }
        $contacts = [
            [$fila,$idContacto ,$nombre,$correo,$telefono ],
            
        ];
    */
        // Filas de contactos
        foreach($datos['ver']as $fila){
            $this->fpdf->Cell(30, 10, $fila->idRol, 1);
            $this->fpdf->Cell(50, 10, $fila->nombreRol, 1);
            $this->fpdf->Cell(80, 10, $fila->descripcion, 1,1);
           
    
        }
    
        // Salida del PDF
        $this->fpdf->Output('Contacto', 'I');
        
        
    }
    
    
    
    
    }
?>
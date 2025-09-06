<?php

namespace App\Controllers;
use App\Models\ProductoModel;

class ProductosController {

    private $model;

    public function __construct() {

        $this->model = new ProductoModel();
    }    

    public function index() {
        $title = 'Productos';
        $content = '../app/Views/Productos/index.php';
        require '../app/Views/layout.php';
    } 
    
    public function crear(){
        $title = 'Crear Productos';
        $content = '../app/Views/Productos/crear.php';
        require '../app/Views/layout.php';
    }
    
    public function guardar(){

        $this->model->Id= $_POST["id"];
        $this->model->Nombre = $_POST['nombre'];
        $this->model->Descripcion = $_POST['descripcion'];
        $this->model->Precio = $_POST['precio'];
        $this->model->Stock = $_POST['stock'];
        $this->model->Categoria = $_POST['categoria'];


        $this->model->guardar(); 

        header('Location: ' . BASE_URL . '/productos');
        
    }
}


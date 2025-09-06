<?php
namespace App\Models;
class ProductoModel {
    public $Id;
    public $Nombre;
    public $Descripcion;
    public $Precio;
    public $Stock;
    public $Categoria;

    public function guardar() {

         echo "<script>alert('Producto agregado correctamente');</script>";;

    }
}


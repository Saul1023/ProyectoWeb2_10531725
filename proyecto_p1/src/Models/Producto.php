<?php
namespace App\Models;
class Producto{
    private $nombre;
    private $cantidad;
    private $precio;
    private $descripcion;
    private $imagen;
    private $estado;
    private $id_producto;
    public function __construct($nombre,$cantidad,$precio,$descripcion,$imagen,$estado='Activo',$id_producto=0) {
        $this->nombre = $nombre;
        $this->cantidad=$cantidad;
        $this->precio = $precio;
        $this->descripcion = $descripcion;
        $this->imagen = $imagen;
        $this->estado= $estado;
        $this->id_producto = $id_producto;
    }
    public function getId() {
         return $this->id_producto;
    }
    public function getNombre() { 
        return $this->nombre;
    }
    public function getCantidad() {
        return $this->cantidad;
    }
    public function getPrecio() {
        return $this->precio; 
    }
    public function getDescripcion() {
        return $this->descripcion; 
    }
    public function getImagen() {
        return $this->imagen; 
    }

    public function setId($id_producto) {
        $this->id_producto = $id_producto; 
    }
    public function setNombre($nombre) {
        $this->nombre = $nombre; 
    }
    public function setCantidad($cantidad) {
        $this->cantidad = $cantidad; 
    }
    public function setPrecio($precio) {
        $this->precio = $precio; 
    }
    public function setDescripcion($descripcion) {
        $this->descripcion = $descripcion; 
    }
    public function setImagen($imagen) {
        $this->imagen = $imagen; 
    }
    public function getEstado() {
        return $this->estado;
    }

    public function setEstado($estado) {
        $this->estado = $estado;
    }

    public function __toString() {
        return "{".$this->nombre.",".$this->precio."}";
    }
}
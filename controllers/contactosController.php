<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/contactos.php';
class ContactosController{

    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->conectar();
        $this->model = new Contacto($db);
    }


    public function index() {
       return $this->model->obtenerTodos();
    }

    public function crear($nombre, $telefono, $direccion, $correo) {
        return $this->model->crear($nombre, $telefono, $direccion, $correo);
    }
        

    public function editar($id, $nombre, $telefono, $direccion, $correo) {
        return $this->model->editar($id, $nombre, $telefono, $direccion, $correo);
    }
    
    public function eliminar($id) {
        return $this->model->eliminar($id);
    }

    public function obtenerPorId($id) {
        return $this->model->obtenerPorId($id);
    }
        

}

    
    

?>
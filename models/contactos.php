<?php
class Contacto {
    private $conn;
    private $table = "contactos";

    public function __construct($db) {
        $this->conn = $db;
    }

    
    public function obtenerTodos() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    public function crear($nombre, $telefono, $direccion, $correo) {
        $query = "INSERT INTO " . $this->table . " (nombre, telefono, direccion, correo) 
                  VALUES (:nombre, :telefono, :direccion, :correo)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":telefono", $telefono);
        $stmt->bindParam(":direccion", $direccion);
        $stmt->bindParam(":correo", $correo);

        return $stmt->execute();
    }

    
    public function editar($id, $nombre, $telefono, $direccion, $correo) {
        $query = "UPDATE " . $this->table . " 
                  SET nombre = :nombre, telefono = :telefono, direccion = :direccion, correo = :correo
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":telefono", $telefono);
        $stmt->bindParam(":direccion", $direccion);
        $stmt->bindParam(":correo", $correo);

        return $stmt->execute();
    }

    
    public function eliminar($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>
<?php
include "db.php";

class Cliente {
    private $conn;

    public function __construct() {
        $db = new Conexion();
        $this->conn = $db->conn;
    }

    public function crear($nombre, $email, $telefono) {
        $stmt = $this->conn->prepare("INSERT INTO clientes (nombre,email,telefono) VALUES (?,?,?)");
        $stmt->bind_param("sss", $nombre, $email, $telefono);
        $stmt->execute();
        $stmt->close();
    }

    public function leer() {
        $result = $this->conn->query("SELECT * FROM clientes");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function actualizar($id, $nombre, $email, $telefono) {
        $stmt = $this->conn->prepare("UPDATE clientes SET nombre=?, email=?, telefono=? WHERE id=?");
        $stmt->bind_param("sssi", $nombre, $email, $telefono, $id);
        $stmt->execute();
        $stmt->close();
    }

    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM clientes WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
public function buscar($texto, $orden = "id") {
    $texto = "%".$texto."%";
    $allowed = ["id","nombre","email","telefono"];
    if(!in_array($orden, $allowed)) $orden = "id";
    $stmt = $this->conn->prepare("SELECT * FROM clientes WHERE nombre LIKE ? OR email LIKE ? ORDER BY $orden ASC");
    $stmt->bind_param("ss", $texto, $texto);
    $stmt->execute();
    $result = $stmt->get_result();
    $clientes = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $clientes;
}

}
?>

<?php
require_once "../Model/conexion.php";

class EventoController {

    private $db;

    public function __construct() {
        global $conexion;
        $this->db = $conexion;
    }

    // CREAR evento
    public function crear($titulo, $descripcion, $fecha, $ciudad) {
        $sql  = "INSERT INTO eventos (titulo, descripcion, fecha, ciudad) 
                 VALUES (:titulo, :descripcion, :fecha, :ciudad)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'      => $titulo,
            ':descripcion' => $descripcion,
            ':fecha'       => $fecha,
            ':ciudad'      => $ciudad
        ]);
    }

    // LEER todos los eventos
    public function listar() {
        $sql  = "SELECT * FROM eventos ORDER BY fecha ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // LEER un evento
    public function buscarPorId($id) {
        $sql  = "SELECT * FROM eventos WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // ACTUALIZAR evento
    public function actualizar($id, $titulo, $descripcion, $fecha, $ciudad) {
        $sql  = "UPDATE eventos SET titulo = :titulo, descripcion = :descripcion, 
                 fecha = :fecha, ciudad = :ciudad WHERE id = :id";
      $stmt = $this->db->prepare($sql);
        return $stmt->execute([
      ':titulo'      => $titulo,
    ':descripcion' => $descripcion,
            ':fecha'       => $fecha,
            ':ciudad'      => $ciudad,
            ':id'          => $id
        ]);}
    // ELIMINAR evento
    public function eliminar($id) {
        $sql  = "DELETE FROM eventos WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
<?php

require_once "../config/database.php";

class Task {

    private $conexion;

    public function __construct() {

        $database = new Database();
        $this->conexion = $database->conectar();
    }

    // GUARDAR
    public function guardar($titulo, $descripcion) {

        $query = "INSERT INTO tareas(titulo, descripcion)
                  VALUES(:titulo, :descripcion)";

        $stmt = $this->conexion->prepare($query);

        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":descripcion", $descripcion);

        return $stmt->execute();
    }

    // MOSTRAR
    public function mostrar() {

        $query = "SELECT * FROM tareas ORDER BY id DESC";

        $stmt = $this->conexion->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ELIMINAR
    public function eliminar($id) {

        $query = "DELETE FROM tareas WHERE id = :id";

        $stmt = $this->conexion->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    // OBTENER
    public function obtener($id) {

        $query = "SELECT * FROM tareas WHERE id = :id";

        $stmt = $this->conexion->prepare($query);

        $stmt->bindParam(":id", $id);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ACTUALIZAR
    public function actualizar($id, $titulo, $descripcion) {

        $query = "UPDATE tareas 
                  SET titulo = :titulo,
                      descripcion = :descripcion
                  WHERE id = :id";

        $stmt = $this->conexion->prepare($query);

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":descripcion", $descripcion);

        return $stmt->execute();
    }

    // CAMBIAR ESTADO
    public function cambiarEstado($id) {

        $query = "UPDATE tareas
                  SET estado = 'Completada'
                  WHERE id = :id";

        $stmt = $this->conexion->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }
}

?>
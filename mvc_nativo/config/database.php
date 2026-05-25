<?php

class Database {

    private $host = "localhost";
    private $db_name = "taskorganizer";
    private $username = "root";
    private $password = "";

    public function conectar() {

        try {

            $conexion = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );

            $conexion->exec("set names utf8");

            return $conexion;

        } catch(PDOException $e) {

            echo "Error de conexión: " . $e->getMessage();
        }
    }
}

?>
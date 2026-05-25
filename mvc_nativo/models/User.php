<?php

require_once "../config/database.php";

class User {

    private $conexion;

    public function __construct() {

        $database = new Database();
        $this->conexion = $database->conectar();
    }

    // REGISTRAR USUARIO
    public function registrar($nombre, $correo, $password) {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO usuarios(nombre, email, password)
                  VALUES(:nombre, :email, :password)";

        $stmt = $this->conexion->prepare($query);

        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":email", $correo);
        $stmt->bindParam(":password", $passwordHash);

        return $stmt->execute();
    }

    // LOGIN
    public function login($correo, $password) {

        $query = "SELECT * FROM usuarios WHERE email = :email";

        $stmt = $this->conexion->prepare($query);

        $stmt->bindParam(":email", $correo);

        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if($usuario){

            if(password_verify($password, $usuario['password'])){

                return $usuario;
            }
        }

        return false;
    }
}

?>
<?php

require_once "../models/User.php";

class AuthController {

    // REGISTRO
    public function register() {

        if($_POST){

            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $password = $_POST['password'];

            $user = new User();

            if($user->registrar($nombre, $correo, $password)){

                echo "Usuario registrado correctamente";

            }else{

                echo "Error al registrar";
            }
        }
    }

    // LOGIN
    public function login() {

        if($_POST){

            $correo = $_POST['correo'];
            $password = $_POST['password'];

            $user = new User();

            $resultado = $user->login($correo, $password);

            if($resultado){

                header("Location: dashboard.php");
                exit();

            }else{

                echo "Correo o contraseña incorrectos";
            }
        }
    }
}

?>
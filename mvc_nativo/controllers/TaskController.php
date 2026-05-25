<?php

require_once "../models/Task.php";

class TaskController {

    // GUARDAR
    public function guardar() {

        if($_POST){

            $titulo = $_POST['titulo'];
            $descripcion = $_POST['descripcion'];

            $task = new Task();

            if($task->guardar($titulo, $descripcion)){

                header("Location: dashboard.php");
                exit();

            }else{

                echo "ERROR AL GUARDAR";
            }
        }
    }

    // ELIMINAR
    public function eliminar() {

        if(isset($_GET['id'])){

            $id = $_GET['id'];

            $task = new Task();

            if($task->eliminar($id)){

                header("Location: dashboard.php");
                exit();

            }else{

                echo "ERROR AL ELIMINAR";
            }
        }
    }

    // ACTUALIZAR
    public function actualizar() {

        if($_POST){

            $id = $_POST['id'];
            $titulo = $_POST['titulo'];
            $descripcion = $_POST['descripcion'];

            $task = new Task();

            if($task->actualizar($id, $titulo, $descripcion)){

                header("Location: dashboard.php");
                exit();

            }else{

                echo "ERROR AL ACTUALIZAR";
            }
        }
    }

    // AJAX
    public function cambiarEstado() {

        if(isset($_POST['id'])){

            $id = $_POST['id'];

            $task = new Task();

            if($task->cambiarEstado($id)){

                echo "OK";

            }else{

                echo "ERROR";
            }
        }
    }
}

?>
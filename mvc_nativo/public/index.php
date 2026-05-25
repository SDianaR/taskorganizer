<?php

require_once "../controllers/AuthController.php";

$controller = new AuthController();

if($_POST){

    $controller->register();

}else{

    require_once "../views/register.php";
}

?>
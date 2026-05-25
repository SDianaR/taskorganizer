<?php

require_once "../controllers/AuthController.php";

$controller = new AuthController();

if($_POST){

    $controller->login();

}else{

    require_once "../views/login.php";
}

?>
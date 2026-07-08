<?php

require_once "../controllers/JadwalController.php";

$controller = new JadwalController();

if($_SERVER['REQUEST_METHOD']=="GET"){

    $controller->index();

}else{

    $controller->store();

}
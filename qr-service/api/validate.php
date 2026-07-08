<?php

require_once __DIR__ . "/../controllers/QRController.php";

header("Content-Type: application/json");

$controller = new QRController();

$controller->validate();
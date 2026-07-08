<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/../controllers/JadwalController.php";

header("Content-Type: application/json");

$controller = new JadwalController();
$controller->index();
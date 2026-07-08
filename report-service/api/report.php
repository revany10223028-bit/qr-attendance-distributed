<?php

require_once "../controllers/ReportController.php";

header("Content-Type: application/json");

$controller=new ReportController();

$controller->index();
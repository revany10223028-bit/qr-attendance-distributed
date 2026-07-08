<?php

require_once "../controllers/UserController.php";

header("Content-Type: application/json");

$user = new UserController();

$user->index();
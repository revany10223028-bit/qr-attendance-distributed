<?php

require_once "../controllers/AttendanceController.php";

$scan=new AttendanceController();

$scan->scan();
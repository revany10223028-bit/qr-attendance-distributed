<?php

require_once "../config/Database.php";
require_once "../models/Report.php";

class ReportController
{
    private $conn;

    public function __construct()
    {
        $db=new Database();
        $this->conn=$db->connect();
    }

    public function index()
    {
        $report=new Report($this->conn);

        echo json_encode(
            $report->getAll()
        );
    }
}
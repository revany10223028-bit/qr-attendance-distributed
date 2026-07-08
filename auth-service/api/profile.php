<?php

session_start();

if(isset($_SESSION['id'])){

    echo json_encode([

        "status"=>true,

        "id"=>$_SESSION['id'],

        "nama"=>$_SESSION['nama'],

        "role"=>$_SESSION['role']

    ]);

}else{

    echo json_encode([

        "status"=>false,

        "message"=>"Belum Login"

    ]);

}
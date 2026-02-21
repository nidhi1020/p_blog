<?php

$host = $_SERVER['HTTP_HOST'];

if($host == "localhost"){

    // Localhost database (XAMPP / MySQL 3307)
    $servername = "127.0.0.1:3307";
    $username   = "root";
    $password   = "";
    $dbname     = "b";
    $port=3307;

}else{

    // InfinityFree Live Database
    $servername = "sql313.infinityfree.com";
    $username   = "if0_41210149";
    $password   = "97WD7gZC7e3";
    $dbname     = "if0_41210149_pro";
}

$conn = new mysqli($servername,$username,$password,$dbname,$port);

if($conn->connect_error){
    die("Database Connection Failed");
}

?>
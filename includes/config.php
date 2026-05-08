<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "smart_cafe_db";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
    die("Database Connection Failed");
}

?>
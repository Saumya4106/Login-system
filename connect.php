<?php

$server = "localhost";
$user = "root";
$pass = "";


$conn = mysqli_connect($server, $user, $pass);

if(!$conn){
    die("Connection Failed");
}


mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS simple_login");


mysqli_select_db($conn, "simple_login");


$tableQuery = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100)
)";
mysqli_query($conn, $tableQuery);


?>

<?php
session_start();
include "connect.php";

if(!isset($_SESSION['uid'])){
    header("Location: login.php");
}

$id = $_SESSION['uid'];

mysqli_query($conn,"DELETE FROM users WHERE id=$id");

session_destroy();

echo "Account Deleted Successfully.<br><br>";
echo "<a href='signup.php'>Signup Again</a>";
?>

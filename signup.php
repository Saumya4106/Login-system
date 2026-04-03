<?php
include "connect.php";

if(isset($_POST['signup'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "INSERT INTO users(name,email,password) VALUES('$name','$email','$pass')";
    mysqli_query($conn, $sql);

    echo "Signup Successful <br><a href='login.php'>Login Now</a>";
}
?>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button name="signup">Signup</button>
</form>

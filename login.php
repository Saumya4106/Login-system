<?php
session_start();
include "connect.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $res = mysqli_query($conn,$sql);

    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);
        $_SESSION['uid'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        header("Location: home.php");
    } else {
        echo "Invalid email or password";
    }
}
?>

<form method="post">
    Email: <input type="email" name="email"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button name="login">Login</button>
</form>

<br>
<a href="signup.php">Create New Account</a>

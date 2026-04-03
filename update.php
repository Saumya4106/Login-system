<?php
session_start();
include "connect.php";

if(!isset($_SESSION['uid'])){
    header("Location: login.php");
}

$id = $_SESSION['uid'];

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$id";
    mysqli_query($conn,$sql);

    echo "Updated Successfully!";
}

$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$id"));
?>

<form method="post">
    Name: <input type="text" name="name" value="<?php echo $user['name']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $user['email']; ?>"><br><br>
    <button name="update">Update</button>
</form>

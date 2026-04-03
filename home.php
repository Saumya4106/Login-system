<?php
session_start();
if(!isset($_SESSION['uid'])){
    header("Location: login.php");
}
?>

<h3>Welcome, <?php echo $_SESSION['name']; ?></h3>

<a href="update.php">Update Profile</a><br><br>
<a href="delete.php">Delete Account</a><br><br>
<a href="logout.php">Logout</a>

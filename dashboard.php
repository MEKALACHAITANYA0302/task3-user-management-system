<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
?>

<h1>Welcome <?php echo $_SESSION['fullname']; ?></h1>

<a href="users.php">Manage Users</a>
<br><br>

<a href="logout.php">Logout</a>
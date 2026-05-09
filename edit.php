<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");

$user = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    mysqli_query($conn,
    "UPDATE users SET fullname='$fullname', email='$email'
     WHERE id=$id");

    header("Location: users.php");
}
?>

<form method="POST">

<input type="text" name="fullname"
value="<?php echo $user['fullname']; ?>">

<br><br>

<input type="email" name="email"
value="<?php echo $user['email']; ?>">

<br><br>

<button name="update">Update</button>

</form>
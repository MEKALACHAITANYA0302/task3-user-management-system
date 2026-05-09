<?php
include "db.php";

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    // Encrypt Password
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Image Upload
    $filename = $_FILES['profile_pic']['name'];
    $tempname = $_FILES['profile_pic']['tmp_name'];

    $folder = "uploads/".$filename;

    move_uploaded_file($tempname, $folder);

    $sql = "INSERT INTO users(fullname,email,password,profile_pic)
            VALUES('$fullname','$email','$password','$filename')";

    mysqli_query($conn, $sql);

    echo "Registration Successful";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>User Registration</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="fullname" placeholder="Full Name" required><br><br>

    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="password" name="password" placeholder="Password" required><br><br>

    <input type="file" name="profile_pic" required><br><br>

    <button name="register">Register</button>

</form>

<a href="login.php">Login Here</a>

</body>
</html>
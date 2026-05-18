<?php
include 'db.php';

if(isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $query = "INSERT INTO users(username, email, password)
              VALUES('$username', '$email', '$password')";

    if(mysqli_query($conn, $query)) {

        header("Location: login.php");
        exit();

    } else {

        echo "Registration Failed";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<form method="POST">
    <h1>Register</h1>
    <br>

    <input type="text" name="username" placeholder="Username" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="register">Register</button>

    <br><br>

    <a href="login.php" style="color:white;">Already have an account?</a>
</form>

</body>
</html>

<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM users 
              WHERE email='$email' 
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        $_SESSION['username'] = $user['username'];

        header("Location: index.php");
        exit();

    } else {

        $message = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<form method="POST">

    <h1>Login</h1>

    <br>

    <?php
    if($message != "") {
        echo "<p style='color:red;'>$message</p><br>";
    }
    ?>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login">Login</button>

    <br><br>

    <a href="register.php" style="color:white;">
        Create Account
    </a>

</form>

</body>
</html>
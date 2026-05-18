<?php
session_start();
include 'db.php';

if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}

$message = "";

if(isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $message = "Please enter both email and password";
    } else {
        $email = mysqli_real_escape_string($conn, $email);
        $password = mysqli_real_escape_string($conn, $password);

        $query = "SELECT * FROM users WHERE email='$email' AND password='$password' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['is_admin'] = $user['is_admin'];
            header("Location: index.php");
            exit();
        } else {
            $message = "Invalid Email or Password";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - PUMA Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h1>PUMA</h1>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="register.php">Register</a></li>
    </ul>
</nav>

<form method="POST">
    <h1>Login</h1>
    <br>

    <?php if($message != "") { ?>
        <p style='color:#ff0000; text-align:center;'><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <?php if(isset($_GET['success'])) { ?>
        <p style='color:#00cc00; text-align:center;'>Registration successful! Please login.</p>
    <?php } ?>

    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>

    <br><br>
    <a href="register.php" style="color:#ff0000;">Create New Account</a>
    <a href="products.php" style="color:#aaa; margin-top:10px;display:block;">Continue Shopping</a>
</form>

</body>
</html>
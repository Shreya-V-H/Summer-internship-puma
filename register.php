<?php
session_start();
include 'db.php';

if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}

$message = "";

if(isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "All fields are required";
    } else if ($password !== $confirm_password) {
        $message = "Passwords do not match";
    } else if (strlen($password) < 5) {
        $message = "Password must be at least 5 characters";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format";
    } else {
        $username = mysqli_real_escape_string($conn, $username);
        $email = mysqli_real_escape_string($conn, $email);
        $password = mysqli_real_escape_string($conn, $password);

        $check_query = "SELECT id FROM users WHERE email='$email' LIMIT 1";
        $check_result = mysqli_query($conn, $check_query);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $message = "Email already registered";
        } else {
            $query = "INSERT INTO users(username, email, password, is_admin) VALUES('$username', '$email', '$password', 0)";

            if(mysqli_query($conn, $query)) {
                header("Location: login.php?success=1");
                exit();
            } else {
                $message = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - PUMA Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h1>PUMA</h1>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="login.php">Login</a></li>
    </ul>
</nav>

<form method="POST">
    <h1>Register</h1>
    <br>

    <?php if($message != "") { ?>
        <p style='color:#ff0000; text-align:center;'><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password (min 5 chars)" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <button type="submit" name="register">Create Account</button>

    <br><br>
    <a href="login.php" style="color:#ff0000; display:block; text-align:center;">Already have an account?</a>
</form>

</body>
</html>

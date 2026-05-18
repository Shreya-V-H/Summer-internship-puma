<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>PUMA Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h1>PUMA</h1>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
         <?php
            if(isset($_SESSION['username'])) {
                echo "<li><a href='cart.php'>Cart</a></li>";
                if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
                    echo "<li><a href='admin.php'>Admin</a></li>";
                }
                echo "<li><a href='#'>Welcome, ".$_SESSION['username']."</a></li>";
                echo "<li><a href='logout.php'>Logout</a></li>";
            }
            else {
                echo "<li><a href='login.php'>Login</a></li>";
            }
        ?>
    </ul>
</nav>

<section class="hero">
    <h2>Forever Faster</h2>
    <p>Explore the latest PUMA collection</p>
    <br>
    <a href="products.php">
        <button>Shop Now</button>
    </a>
</section>

</body>
</html>

<?php
session_start();
include 'db.php';

$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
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

<section class="products">

<?php
while($row = mysqli_fetch_assoc($result)) {
?>

<div class="card">
    <img src="<?php echo $row['image']; ?>">

    <h3><?php echo $row['name']; ?></h3>

    <p class="price">₹<?php echo $row['price']; ?></p>

    <button class="add-to-cart-btn"
    onclick="addToCartLoggedIn(<?php echo $row['id']; ?>)">
        Add to Cart
    </button>
</div>

<?php
}
?>

</section>

<script src="js/script.js"></script>

</body>
</html>

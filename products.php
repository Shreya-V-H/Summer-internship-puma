<?php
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
        <li><a href="cart.php">Cart</a></li>
    </ul>
</nav>

<section class="products">

<?php
while($row = mysqli_fetch_assoc($result)) {
?>

<div class="card">
    <img src="<?php echo $row['image']; ?>">

    <h3><?php echo $row['name']; ?></h3>

    <p>₹<?php echo $row['price']; ?></p>

    <button onclick="addToCart('<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)">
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

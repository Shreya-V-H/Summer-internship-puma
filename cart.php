<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_query = "SELECT c.*, p.name, p.price FROM cart c 
               JOIN products p ON c.product_id = p.id 
               WHERE c.user_id = $user_id
               ORDER BY c.added_at DESC";
$cart_result = mysqli_query($conn, $cart_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h1>PUMA</h1>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="cart.php">Cart</a></li>
         <?php
            if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
                echo "<li><a href='admin.php'>Admin</a></li>";
            }
            echo "<li><a href='#'>Welcome, ".$_SESSION['username']."</a></li>";
            echo "<li><a href='logout.php'>Logout</a></li>";
        ?>
    </ul>
</nav>

<div class="cart">
    <h1>Your Cart</h1>
    <br>

    <div id="cartItems">
        <?php
        $total = 0;
        if (mysqli_num_rows($cart_result) > 0) {
            while($row = mysqli_fetch_assoc($cart_result)) {
                $item_total = $row['price'] * $row['quantity'];
                $total += $item_total;
        ?>
        <div class="cart-item">
            <div class="item-info">
                <h3><?php echo $row['name']; ?></h3>
                <p>₹<?php echo $row['price']; ?></p>
            </div>
            
            <div class="quantity-control-cart">
                <button class="qty-btn minus" onclick="updateCartQty(<?php echo $row['product_id']; ?>, -1)">−</button>
                <span class="qty-display" id="qty-cart-<?php echo $row['product_id']; ?>"><?php echo $row['quantity']; ?></span>
                <button class="qty-btn plus" onclick="updateCartQty(<?php echo $row['product_id']; ?>, 1)">+</button>
            </div>
            
            <div class="item-total">
                <p>₹<span id="total-<?php echo $row['product_id']; ?>"><?php echo $item_total; ?></span></p>
            </div>
            
            <button class="delete-btn" onclick="removeFromCart(<?php echo $row['product_id']; ?>)" title="Remove from cart">
                ✕
            </button>
        </div>
        <?php
            }
        } else {
            echo "<p>Your cart is empty</p>";
        }
        ?>
    </div>

    <br>

    <h2 id="total">Total: ₹<?php echo $total; ?></h2>
    
    <br>
    <button class="checkout-btn" onclick="checkout()">Proceed to Checkout</button>
</div>

<script src="js/script.js"></script>

</body>
</html>

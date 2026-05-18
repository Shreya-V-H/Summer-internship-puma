<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$cart_query = "
SELECT c.*, p.name, p.price, p.image
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_id = $user_id
ORDER BY c.added_at DESC
";

$cart_result = mysqli_query($conn, $cart_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart - PUMA Store</title>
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

<div class="container">

    <h1 class="section-title">Your Cart</h1>

    <div class="cart-container">

        <div class="cart-items" id="cartItems">

            <?php

            $total = 0;

            if(mysqli_num_rows($cart_result) > 0) {

                while($row = mysqli_fetch_assoc($cart_result)) {

                    $item_total = $row['price'] * $row['quantity'];
                    $total += $item_total;
            ?>

            <div class="cart-item"
            data-pid="<?php echo $row['product_id']; ?>">

                <div class="cart-item-image">
                    <img src="<?php echo $row['image']; ?>">
                </div>

                <div class="cart-item-details">

                    <h3 class="cart-item-name">
                        <?php echo $row['name']; ?>
                    </h3>

                    <p class="price">
                        ₹<?php echo $row['price']; ?>
                    </p>

                </div>

                <div class="cart-qty">

                    <button class="qty-btn"
                    onclick="updateCartQty(<?php echo $row['product_id']; ?>, -1)">
                        −
                    </button>

                    <span class="qty-display"
                    id="qty-cart-<?php echo $row['product_id']; ?>">
                        <?php echo $row['quantity']; ?>
                    </span>

                    <button class="qty-btn"
                    onclick="updateCartQty(<?php echo $row['product_id']; ?>, 1)">
                        +
                    </button>

                </div>

                <div>

                    <h3 class="price">
                        ₹<span id="item-total-<?php echo $row['product_id']; ?>">
                            <?php echo $item_total; ?>
                        </span>
                    </h3>

                    <br>

                    <button class="cart-remove"
                    onclick="removeFromCart(<?php echo $row['product_id']; ?>)">
                        Remove
                    </button>

                </div>

            </div>

            <?php
                }
            }
            else {
                echo "<h2>Your cart is empty</h2>";
            }
            ?>

        </div>

        <div class="cart-summary">

            <h2>Order Summary</h2>

            <br>

            <div class="summary-item total">
                <span>Total</span>

                <span id="total">
                    ₹<?php echo $total; ?>
                </span>
            </div>

            <button class="checkout-btn"
            onclick="checkout()">
                Proceed to Checkout
            </button>

        </div>

    </div>

</div>

<script src="js/script.js"></script>

</body>
</html>
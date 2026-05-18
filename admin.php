<?php
session_start();
include 'db.php';

// Check if user is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('Location: index.php');
    exit();
}

// Get all products
$products_query = "SELECT * FROM products ORDER BY id DESC";
$products_result = mysqli_query($conn, $products_query);

// Get all users
$users_query = "SELECT * FROM users";
$users_result = mysqli_query($conn, $users_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h1>PUMA</h1>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="cart.php">Cart</a></li>
        <li><a href="admin.php">Admin</a></li>
        <li><a href="#">Welcome, <?php echo $_SESSION['username']; ?></a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="admin-container">
    <h1>Admin Panel</h1>
    
    <?php
    if(isset($_GET['success'])) {
        echo "<div class='alert success'>Product added successfully!</div>";
    }
    if(isset($_GET['error'])) {
        echo "<div class='alert error'>Error adding product. Please try again.</div>";
    }
    ?>
    
    <div class="admin-content">
        <div class="add-product-section">
            <h2>Add New Product</h2>
            <form action="add_product.php" method="POST" class="admin-form">
                <input type="text" name="name" placeholder="Product Name" required>
                <input type="number" step="0.01" name="price" placeholder="Price" required>
                <input type="text" name="image" placeholder="Image URL" required>
                <input type="text" name="category" placeholder="Category" required>
                <button type="submit" class="btn-primary">Add Product</button>
            </form>
        </div>
        
        <div class="products-list-section">
            <h2>All Products (<?php echo mysqli_num_rows($products_result); ?>)</h2>
            <div class="admin-products-table">
                <?php
                while($row = mysqli_fetch_assoc($products_result)) {
                ?>
                <div class="admin-product-item">
                    <div class="product-img">
                        <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    </div>
                    <div class="product-details">
                        <h4><?php echo $row['name']; ?></h4>
                        <p class="category"><?php echo $row['category']; ?></p>
                        <p class="price">₹<?php echo $row['price']; ?></p>
                    </div>
                    <div class="product-actions">
                        <button class="btn-delete" onclick="deleteProduct(<?php echo $row['id']; ?>)">Delete</button>
                    </div>
                </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script src="js/script.js"></script>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<form action="add_product.php" method="POST">
    <h1>Add Product</h1>
    <br>

    <input type="text" name="name" placeholder="Product Name" required>

    <input type="number" name="price" placeholder="Price" required>

    <input type="text" name="image" placeholder="Image URL" required>

    <input type="text" name="category" placeholder="Category" required>

    <button type="submit">Add Product</button>
</form>

</body>
</html>

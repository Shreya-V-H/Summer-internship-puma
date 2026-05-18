<?php
include 'db.php';

$name = $_POST['name'];
$price = $_POST['price'];
$image = $_POST['image'];
$category = $_POST['category'];

$query = "INSERT INTO products(name, price, image, category)
VALUES('$name', '$price', '$image', '$category')";

mysqli_query($conn, $query);

header('Location: products.php');
?>

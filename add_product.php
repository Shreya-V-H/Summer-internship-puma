<?php
session_start();
include 'db.php';

// Check if user is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $query = "INSERT INTO products(name, price, image, category)
    VALUES('$name', '$price', '$image', '$category')";

    if (mysqli_query($conn, $query)) {
        header('Location: admin.php?success=1');
    } else {
        header('Location: admin.php?error=1');
    }
    exit();
}
?>

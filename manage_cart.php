<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = intval($_SESSION['user_id']);
$action = $_POST['action'] ?? '';
$product_id = intval($_POST['product_id'] ?? 0);

if ($action == 'add') {
    $quantity = intval($_POST['quantity'] ?? 1);
    if ($quantity < 1) $quantity = 1;
    
    $check_query = "SELECT id FROM cart WHERE user_id = $user_id AND product_id = $product_id LIMIT 1";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $update_query = "UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND product_id = $product_id";
        if (!mysqli_query($conn, $update_query)) {
            echo json_encode(['success' => false, 'message' => 'Error updating cart']);
            exit();
        }
    } else {
        $insert_query = "INSERT INTO cart(user_id, product_id, quantity) VALUES($user_id, $product_id, $quantity)";
        if (!mysqli_query($conn, $insert_query)) {
            echo json_encode(['success' => false, 'message' => 'Error adding to cart']);
            exit();
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'Added to cart']);
}
}
else if ($action == 'update') {
    $quantity = intval($_POST['quantity'] ?? 0);
    
    if ($quantity <= 0) {
        $del_query = "DELETE FROM cart WHERE user_id = $user_id AND product_id = $product_id";
        mysqli_query($conn, $del_query);
        echo json_encode(['success' => true, 'message' => 'Item removed']);
    } else {
        $upd_query = "UPDATE cart SET quantity = $quantity WHERE user_id = $user_id AND product_id = $product_id";
        if (mysqli_query($conn, $upd_query)) {
            echo json_encode(['success' => true, 'message' => 'Cart updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error updating cart']);
        }
    }
}
else if ($action == 'remove') {
    $del_query = "DELETE FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    if (mysqli_query($conn, $del_query)) {
        echo json_encode(['success' => true, 'message' => 'Removed from cart']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error removing item']);
    }
}
else if ($action == 'get_cart') {
    $get_query = "SELECT c.id, c.quantity, p.id as pid, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id ORDER BY c.added_at DESC";
    $cart_result = mysqli_query($conn, $get_query);
    
    $cart_items = [];
    $total = 0;
    
    if ($cart_result) {
        while ($row = mysqli_fetch_assoc($cart_result)) {
            $item_total = floatval($row['price']) * intval($row['quantity']);
            $total += $item_total;
            $cart_items[] = [
                'product_id' => $row['pid'],
                'name' => $row['name'],
                'price' => floatval($row['price']),
                'quantity' => intval($row['quantity']),
                'item_total' => $item_total
            ];
        }
    }
    
    echo json_encode(['success' => true, 'items' => $cart_items, 'total' => $total]);
}
else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>

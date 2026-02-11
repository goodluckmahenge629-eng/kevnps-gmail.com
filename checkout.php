<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    die("Please login to place an order.");
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

if($data && count($data) > 0){
    $_SESSION['cart'] = [];
    foreach($data as $item){
        $_SESSION['cart'][] = $item;
    }
} else {
    die("Your cart is empty!");
}
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
    $total = 0;

    // Calculate total
    foreach($_SESSION['cart'] as $product_id => $qty){
        $stmt = $conn->prepare("SELECT price FROM products WHERE id=?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $stmt->bind_result($price);
        $stmt->fetch();
        $stmt->close();
        $total += $price * $qty;
    }

    // Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?,?)");
    $stmt->bind_param("id", $user_id, $total);
    if($stmt->execute()){
        $order_id = $stmt->insert_id;

        // Insert into order_items
        foreach($_SESSION['cart'] as $product_id => $qty){
            $stmt_item = $conn->prepare("SELECT price FROM products WHERE id=?");
            $stmt_item->bind_param("i", $product_id);
            $stmt_item->execute();
            $stmt_item->bind_result($price);
            $stmt_item->fetch();
            $stmt_item->close();

            $stmt_insert = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
            $stmt_insert->bind_param("iiid", $order_id, $product_id, $qty, $price);
            $stmt_insert->execute();
            $stmt_insert->close();
        }

        // Clear cart
        unset($_SESSION['cart']);
        echo "Order placed successfully! Order ID: $order_id, Total: $total TSH";

    } else {
        echo "Error placing order: " . $stmt->error;
    }

} else {
    echo "Your cart is empty!";
}
?>

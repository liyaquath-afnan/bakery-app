<?php
session_start();
include("../config/db.php");
include("../includes/header.php");

$user_id = $_SESSION['user']['id'];
$total = 0;

foreach($_SESSION['cart'] as $item){
    $res = $conn->query("SELECT * FROM products WHERE id=".$item['id']);
    $p = $res->fetch_assoc();
    $total += $p['price'] * $item['qty'];
}

$conn->query("INSERT INTO orders (user_id,total) VALUES ($user_id,$total)");
$order_id = $conn->insert_id;

foreach($_SESSION['cart'] as $item){
    $conn->query("INSERT INTO order_items (order_id,product_id,quantity)
                  VALUES ($order_id,{$item['id']},{$item['qty']})");
}

$_SESSION['cart'] = [];

echo "Order Placed!";
<?php include("../includes/footer.php"); ?>
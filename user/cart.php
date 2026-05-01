<?php
session_start();
include("../config/db.php");
include("../includes/header.php");

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_POST['id'])){
    $_SESSION['cart'][] = [
        'id' => $_POST['id'],
        'qty' => $_POST['qty']
    ];
}

echo "<h2>Cart</h2>";

$total = 0;

foreach($_SESSION['cart'] as $item){
    $res = $conn->query("SELECT * FROM products WHERE id=".$item['id']);
    $p = $res->fetch_assoc();

    $subtotal = $p['price'] * $item['qty'];
    $total += $subtotal;

    echo $p['name']." - ₹".$subtotal."<br>";
}

echo "<h3>Total: ₹$total</h3>";
?>

<a href="place_order.php">Place Order</a>
<?php include("../includes/footer.php"); ?>
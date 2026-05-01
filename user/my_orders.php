<?php
session_start();
include("../config/db.php");
include("../includes/header.php");

$user_id = $_SESSION['user']['id'];

$res = $conn->query("SELECT * FROM orders WHERE user_id=$user_id");

echo "<h2>My Orders</h2>";

while($row = $res->fetch_assoc()){
    echo "Order #".$row['id']." - ₹".$row['total']."<br>";
}
<?php include("../includes/footer.php"); ?>
<?php
include("../config/db.php");
include("../includes/header.php");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['desc'];

    $conn->query("INSERT INTO products (name,price,description) VALUES ('$name','$price','$desc')");
    header("Location: dashboard.php");
}
?>

<form method="POST">
<input name="name" placeholder="Product Name">
<input name="price" placeholder="Price">
<textarea name="desc"></textarea>
<button name="add">Add</button>
</form>
<?php include("../includes/footer.php"); ?>
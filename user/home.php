<?php
session_start();
include("../config/db.php");
include("../includes/header.php");

$result = $conn->query("SELECT * FROM products");
?>

<h2 style="text-align:center; color:white;">Our Bakery Items 🍩</h2>

<div style="display:flex; flex-wrap:wrap; justify-content:center;">
<?php while($row = $result->fetch_assoc()){ ?>
    <div class="card">
        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>

        <form action="cart.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="number" name="qty" value="1">
            <button>Add</button>
        </form>
    </div>
<?php } ?>
</div>
<?php include("../includes/footer.php"); ?>
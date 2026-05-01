<?php
session_start();
include("../config/db.php");
include("../includes/header.php");

if($_SESSION['user']['role'] != 'admin'){
    die("Access Denied");
}

$result = $conn->query("SELECT * FROM products");
?>

<div class="container">
    <div class="dashboard">
        <h2>Admin Dashboard 🍰</h2>
    </div>

    <div class="grid">
        <?php while($row = $result->fetch_assoc()){ ?>
            <div class="card">
                <h3><?php echo $row['name']; ?></h3>
                <p>₹<?php echo $row['price']; ?></p>
                <p><?php echo $row['description']; ?></p>

                <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn">
                    Delete
                </a>
            </div>
        <?php } ?>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
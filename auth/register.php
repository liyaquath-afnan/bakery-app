<?php
include("../config/db.php");

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($check->num_rows > 0){
        $error = "Email already exists!";
    } else {
        $conn->query("INSERT INTO users (name,email,password,role)
                      VALUES ('$name','$email','$password','$role')");
        header("Location: login.php");
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="form-box">
    <h2>Register</h2>

    <?php if(isset($error)) echo "<p>$error</p>"; ?>

    <form method="POST">
        <input name="name" placeholder="Name" required>
        <input name="email" placeholder="Email" required>
        <input name="password" type="password" required>

        <select name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>

        <button name="register">Register</button>
    </form>
</div>
<?php
include 'db.php';
session_start();

$msg = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $msg = "Email already exists!";
    } else {
        mysqli_query($conn, "INSERT INTO users (name, email, phone, password) VALUES ('$name','$email','$phone','$pass')");
        $msg = "Registered successfully! <a href='login.php'>Login</a>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="form-container">
<h2>Register</h2>
<p style="color:red;"><?php echo $msg; ?></p>
<form method="POST">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone">
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Register</button>
</form>
<p>Already registered? <a href="login.php">Login</a></p>
</div>
</body>
</html>

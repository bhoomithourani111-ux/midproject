<?php
include ('db.php');
$id=$_GET['id'];
$package=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM packages WHERE id=$id"));

if($_SERVER['REQUEST_METHOD']=='POST'){
    $title=$_POST['title'];
    $dest=$_POST['destination'];
    $price=$_POST['price'];
    $dur=$_POST['duration'];
    $desc=$_POST['description'];
    $img=$_POST['image'];
    mysqli_query($conn,"UPDATE packages SET title='$title', destination='$dest', price='$price', duration='$dur', description='$desc', image='$img' WHERE id=$id");
    header("Location: list_packages.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Package</title><link rel="stylesheet" href="../styles.css"></head>
<body>
<h2>Edit Package</h2>
<form method="POST">
<input type="text" name="title" value="<?= $package['title'] ?>" required><br>
<input type="text" name="destination" value="<?= $package['destination'] ?>" required><br>
<input type="number" name="price" value="<?= $package['price'] ?>" required><br>
<input type="number" name="duration" value="<?= $package['duration'] ?>" required><br>
<textarea name="description"><?= $package['description'] ?></textarea><br>
<input type="text" name="image" value="<?= $package['image'] ?>"><br>
<button type="submit">Update</button>
</form>
</body>
</html>

<?php
include ('db.php');
$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM packages WHERE id=$id");
header("Location: list_packages.php");
?>

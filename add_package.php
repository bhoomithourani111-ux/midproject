<?php
include "db.php"; // Make sure this path is correct

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $dest = mysqli_real_escape_string($conn, $_POST['destination']);
    $price = floatval($_POST['price']);
    $dur = intval($_POST['duration']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image_name = time() . "_" . $_FILES['image']['name']; // unique filename
        $image_tmp = $_FILES['image']['tmp_name'];
        $upload_dir = "images/"; // make sure this folder exists

        if (move_uploaded_file($image_tmp, $upload_dir . $image_name)) {
            // Insert into database
            $query = "INSERT INTO packages (title,destination,price,duration,description,image) 
                      VALUES ('$title','$dest','$price','$dur','$desc','$image_name')";
            if (mysqli_query($conn, $query)) {
                header("Location: list_packages.php");
                exit;
            } else {
                echo "Database error: " . mysqli_error($conn);
            }
        } else {
            echo "Failed to upload image.";
        }
    } else {
        echo "Please select an image.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Package</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Add Package</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Title" required><br>
    <input type="text" name="destination" placeholder="Destination" required><br>
    <input type="number" name="price" placeholder="Price" required><br>
    <input type="number" name="duration" placeholder="Duration (days)" required><br>
    <textarea name="description" placeholder="Description" required></textarea><br>
    <input type="file" name="image" accept="image/*" required><br>
    <button type="submit">Add</button>
</form>
</body>
</html>

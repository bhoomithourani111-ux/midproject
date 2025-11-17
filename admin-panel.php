<?php
session_start();
include("db.php"); // Make sure this file has $conn = mysqli_connect(...);

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Travel & Tour Management</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        h1, h2 {
            text-align: center;
        }
        .btn {
            display: inline-block;
            margin: 10px 5px;
            padding: 10px 20px;
            background: #007bff;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
        }
        .btn:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        img {
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🌍 Admin Panel</h1>
    <a href="add_package.php" class="btn">➕ Add New Package</a>
    <a href="logout.php" class="btn">🚪 Logout</a>

    <h2>All Travel Packages</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Destination</th>
            <th>Price</th>
            <th>Duration</th>
            <th>Description</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>

        <?php
        // ✅ Fetch unique packages only once
        $query = "SELECT id, title, destination, price, duration, description, image 
                  FROM packages 
                  GROUP BY title 
                  ORDER BY id ASC";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['title']}</td>
                        <td>{$row['destination']}</td>
                        <td>Rs {$row['price']}</td>
                        <td>{$row['duration']} days</td>
                        <td>{$row['description']}</td>
                        <td><img src='images/{$row['image']}' width='80' height='60'></td>
                        <td>
                            <a href='edit_package.php?id={$row['id']}'>Edit</a> | 
                            <a href='delete_package.php?id={$row['id']}' onclick='return confirm(\"Delete this package?\")'>Delete</a>
                        </td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No packages found.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>

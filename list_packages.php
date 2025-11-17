<<?php
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Travel Packages</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h1>🌎 All Travel Packages</h1>
    <a href="admin_panel.php" class="btn">⬅ Back to Dashboard</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Destination</th>
            <th>Price</th>
            <th>Duration (days)</th>
            <th>Image</th>
            <th>Action</th>
        </tr>

        <?php
        $query = "SELECT * FROM packages";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['title']}</td>
                        <td>{$row['destination']}</td>
                        <td>Rs " . number_format($row['price']) . "</td>
                        <td>{$row['duration']}</td>
                        <td><img src='images/{$row['image']}' width='80' height='60'></td>
                        <td>
                            <a href='edit_package.php?id={$row['id']}'>Edit</a> |
                            <a href='delete_package.php?id={$row['id']}' onclick='return confirm(\"Delete this package?\")'>Delete</a>
                        </td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No packages found!</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>

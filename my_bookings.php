<?php
// my_bookings.php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);

// Handle cancel (soft delete to status 'Cancelled')
if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
    $bid = intval($_GET['cancel']);
    // ensure booking belongs to user
    $q = "UPDATE bookings SET status='Cancelled' WHERE id=$bid AND user_id=$user_id";
    mysqli_query($conn, $q);
    $_SESSION['flash'] = "Booking cancelled.";
    header("Location: my_bookings.php");
    exit;
}

// optional flash message
$flash = "";
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

$q = "SELECT b.id AS booking_id, b.booking_date, b.status,
             p.id AS package_id, p.title, p.destination, p.price, p.image
      FROM bookings b
      JOIN packages p ON b.package_id = p.id
      WHERE b.user_id = $user_id
      ORDER BY b.booking_date DESC";
$res = mysqli_query($conn, $q);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Bookings</title>
    <link rel="stylesheet" href="styles.css">
    <style>
      .wrap{width:90%;max-width:1000px;margin:30px auto}
      table{width:100%;border-collapse:collapse}
      th,td{padding:8px;border:1px solid #ddd;text-align:center}
      img.thumb{width:100px;height:60px;object-fit:cover}
      .btn{padding:6px 10px;border-radius:6px;background:#007bff;color:#fff;text-decoration:none}
      .btn-danger{background:#ef476f}
    </style>
</head>
<body>
<div class="wrap">
    <h2>My Bookings</h2>
    <p><a href="index.php" class="btn">← Back to Home</a></p>

    <?php if($flash): ?>
        <p style="color:green;"><?php echo htmlspecialchars($flash); ?></p>
    <?php endif; ?>

    <?php if ($res && mysqli_num_rows($res) > 0): ?>
      <table>
        <tr>
          <th>ID</th><th>Package</th><th>Destination</th><th>Price</th><th>Date</th><th>Status</th><th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($res)): ?>
          <tr>
            <td><?php echo $row['booking_id']; ?></td>
            <td>
              <img class="thumb" src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="">
              <div><?php echo htmlspecialchars($row['title']); ?></div>
            </td>
            <td><?php echo htmlspecialchars($row['destination']); ?></td>
            <td>Rs <?php echo number_format($row['price'],2); ?></td>
            <td><?php echo $row['booking_date']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
              <?php if($row['status'] !== 'Cancelled'): ?>
                <a class="btn btn-danger" href="my_bookings.php?cancel=<?php echo $row['booking_id']; ?>" onclick="return confirm('Cancel booking?');">Cancel</a>
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p>You have no bookings yet. <a href="index.php">Browse packages</a></p>
    <?php endif; ?>
</div>
</body>
</html>

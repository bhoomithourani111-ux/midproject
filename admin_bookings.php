<?php
// admin_bookings.php  (place at project root)
include "db.php";
session_start();
// optional admin protection here

$q = "SELECT b.id, b.booking_date, b.status, u.id AS user_id, u.name AS user_name, u.email,
             p.id AS package_id, p.title, p.destination, p.price
      FROM bookings b
      JOIN users u ON b.user_id = u.id
      JOIN packages p ON b.package_id = p.id
      ORDER BY b.booking_date DESC";
$res = mysqli_query($conn, $q);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>All Bookings - Admin</title>
  <link rel="stylesheet" href="styles.css">
  <style> .wrap{width:90%;max-width:1100px;margin:20px auto} table{width:100%;border-collapse:collapse} th,td{padding:8px;border:1px solid #ddd}</style>
</head>
<body>
<div class="wrap">
  <h2>All Bookings (Admin)</h2>
  <a href="admin-panel.php" class="btn">← Back to Admin</a>
  <?php if ($res && mysqli_num_rows($res) > 0): ?>
    <table>
      <tr><th>ID</th><th>User</th><th>Email</th><th>Package</th><th>Destination</th><th>Price</th><th>Date</th><th>Status</th></tr>
      <?php while ($r = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?php echo $r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['user_name']); ?></td>
          <td><?php echo htmlspecialchars($r['email']); ?></td>
          <td><?php echo htmlspecialchars($r['title']); ?></td>
          <td><?php echo htmlspecialchars($r['destination']); ?></td>
          <td>Rs <?php echo number_format($r['price'],2); ?></td>
          <td><?php echo $r['booking_date']; ?></td>
          <td><?php echo $r['status']; ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>No bookings found.</p>
  <?php endif; ?>
</div>
</body>
</html>

<?php
session_start();

// Include database connection if exists
$db_included = false;
if (file_exists(__DIR__ . '/db.php')) {
    include __DIR__ . '/db.php';
    if (isset($conn) && $conn instanceof mysqli) {
        $db_included = true;
    }
}

// Prepare packages from database or fallback
$packages = [];

if ($db_included) {
    $query = "SELECT id, title, destination, price, duration, description, image FROM packages ORDER BY id ASC";
    $res = @mysqli_query($conn, $query);
    if ($res && mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            $packages[] = [
                'id' => $row['id'] ?? '',
                'img' => 'images/' . ($row['image'] ?? ''),
                'title' => $row['title'] ?? '',
                'destination' => $row['destination'] ?? '',
                'price' => $row['price'] ?? 0,
                'duration' => $row['duration'] ?? '',
                'desc' => $row['description'] ?? ''
            ];
        }
    }
}

// Fallback packages if DB fails
if (empty($packages)) {
    $packages = [
        ['id' => 1, 'img' => 'images/skardu.jpg', 'title' => 'Skardu Adventure', 'destination' => 'Skardu, Pakistan', 'price' => 45000, 'duration' => '5 days', 'desc' => 'Explore Skardu with guided tours and luxury stays.'],
        ['id' => 2, 'img' => 'images/hunza.jpg', 'title' => 'Hunza Valley Tour', 'destination' => 'Hunza, Pakistan', 'price' => 55000, 'duration' => '6 days', 'desc' => 'Enjoy the breathtaking views of Hunza with comfortable travel.'],
        ['id' => 3, 'img' => 'images/maldives.jpg', 'title' => 'Maldives Escape', 'destination' => 'Maldives', 'price' => 250000, 'duration' => '7 days', 'desc' => 'Relax in the Maldives with island experiences and spa sessions.'],
        ['id' => 4, 'img' => 'images/dubai.jpg', 'title' => 'Dubai Tour', 'destination' => 'Dubai, UAE', 'price' => 75000, 'duration' => '3 days', 'desc' => 'Experience desert safaris, shopping, and luxury hotels.'],
        ['id' => 5, 'img' => 'images/paris.jpg', 'title' => 'Paris Vacation', 'destination' => 'Paris, France', 'price' => 200000, 'duration' => '5 days', 'desc' => 'Visit the Eiffel Tower and experience the romance of Paris.'],
        ['id' => 6, 'img' => 'images/turkey.jpg', 'title' => 'Istanbul Experience', 'destination' => 'Istanbul, Turkey', 'price' => 120000, 'duration' => '6 days', 'desc' => 'Explore the blend of East and West in Istanbul’s culture.'],
        ['id' => 7, 'img' => 'images/bali.jpg', 'title' => 'Bali Getaway', 'destination' => 'Bali, Indonesia', 'price' => 180000, 'duration' => '7 days', 'desc' => 'Relax at tropical beaches and experience Balinese traditions.'],
        ['id' => 8, 'img' => 'images/murree.jpg', 'title' => 'Murree Hills Retreat', 'destination' => 'Murree, Pakistan', 'price' => 30000, 'duration' => '3 days', 'desc' => 'Enjoy cool weather, pine trees, and peaceful mountain resorts.']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>🌎 Travel & Tour Management</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    body { font-family: Arial, sans-serif; margin: 0; background-color: #f5f7fa; }
    header nav { background-color: #007bff; padding: 15px; text-align: center; }
    header nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; font-size: 16px; }
    header nav a:hover { text-decoration: underline; }
    .container { width: 90%; max-width: 1100px; margin: 40px auto; }
    h1 { text-align: center; color: #222; margin-bottom: 30px; }
    .packages { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; }
    .package { background: white; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); overflow: hidden; text-align: center; transition: 0.3s; }
    .package:hover { transform: translateY(-6px); }
    .package img { width: 100%; height: 180px; object-fit: cover; }
    .package-content { padding: 15px; }
    .package-content h3 { color: #007bff; }
    .package-content p { color: #555; font-size: 14px; }
    .price { font-weight: bold; color: #28a745; }
    .book-btn { display: inline-block; margin-top: 10px; padding: 10px 15px; background: #007bff; color: white; border-radius: 5px; text-decoration: none; }
    .book-btn:hover { background: #0056b3; }
    footer { background: #333; color: white; text-align: center; padding: 15px; margin-top: 40px; }
    @media (max-width: 480px) { .package img { height: 140px; } }
  </style>
</head>
<body>

  <!-- Navigation -->
  <header>
    <nav>
      <a href="index.php">Home</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="my_bookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
      <a href="./admin-panel.php">Admin Panel</a>
    </nav>
  </header>

  <div class="container">
    <h1>Explore Our Packages</h1>

    <div class="packages">
      <?php foreach ($packages as $pkg): 
        $img = isset($pkg['img']) ? $pkg['img'] : (isset($pkg['image']) ? 'images/'.$pkg['image'] : 'images/no-image.png');
        $title = $pkg['title'] ?? '';
        $destination = $pkg['destination'] ?? '';
        $price = is_numeric($pkg['price']) ? number_format($pkg['price']) : htmlspecialchars($pkg['price'] ?? '');
        $duration = $pkg['duration'] ?? '';
        $desc = $pkg['desc'] ?? $pkg['description'] ?? '';
        $id = $pkg['id'] ?? '';
      ?>
        <div class="package">
          <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($title); ?>">
          <div class="package-content">
            <h3><?php echo htmlspecialchars($title); ?></h3>
            <p><b>Destination:</b> <?php echo htmlspecialchars($destination); ?></p>
            <p class="price">Rs <?php echo $price; ?></p>
            <p><b>Duration:</b> <?php echo htmlspecialchars($duration); ?></p>
            <p><?php echo htmlspecialchars($desc); ?></p>

            <?php if (isset($_SESSION['user_id'])): ?>
              <a href="book_package.php?id=<?php echo urlencode($id); ?>" class="book-btn">Book Now</a>
            <?php else: ?>
              <a href="login.php" class="book-btn">Book Now</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <footer>
    &copy; <?php echo date("Y"); ?> Travel & Tour Management | All Rights Reserved.
  </footer>

</body>
</html>

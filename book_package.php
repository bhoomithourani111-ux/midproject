<?php
session_start();
include "db.php";

// Redirect to login if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);

// Check if package ID is provided in URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $package_id = intval($_GET['id']);

    // Check if package exists
    $check_package = "SELECT * FROM packages WHERE id = $package_id";
    $package_result = mysqli_query($conn, $check_package);

    if (mysqli_num_rows($package_result) > 0) {

        // Check if user already booked this package (active)
        $check_booking = "SELECT * FROM bookings 
                          WHERE user_id = $user_id 
                          AND package_id = $package_id 
                          AND status = 'Active'";
        $check_result = mysqli_query($conn, $check_booking);

        if (mysqli_num_rows($check_result) == 0) {
            // Insert new booking
            $query = "INSERT INTO bookings (user_id, package_id, status) 
                      VALUES ($user_id, $package_id, 'Active')";
            if (mysqli_query($conn, $query)) {
                $_SESSION['flash'] = "✅ Booking successful!";
            } else {
                $_SESSION['flash'] = "❌ Error while booking: " . mysqli_error($conn);
            }
        } else {
            $_SESSION['flash'] = "⚠️ You already have an active booking for this package.";
        }

    } else {
        $_SESSION['flash'] = "❌ Package not found.";
    }

    header("Location: my_bookings.php");
    exit;

} else {
    $_SESSION['flash'] = "❌ Invalid package selection.";
    header("Location: index.php");
    exit;
}
?>

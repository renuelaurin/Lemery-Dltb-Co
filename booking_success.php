<?php
session_start();
if (!isset($_SESSION['booking_info'])) {
    echo "<script>alert('No booking data found.'); window.location.href='booking.php';</script>";
    exit();
}

$info = $_SESSION['booking_info'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Success</title>
  <style>
    body {font-family: Poppins, sans-serif; background: #f5f5f5; text-align: center; padding: 40px;}
    .card {background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 400px; margin: auto;}
    h2 {color: #2e7d32;}
  </style>
</head>
<body>
  <div class="card">
    <h2>✅ Booking Confirmed!</h2>
    <p><strong>Name:</strong> <?= htmlspecialchars($info['fullname']) ?></p>
    <p><strong>Trip:</strong> <?= htmlspecialchars($info['departure']) ?> → <?= htmlspecialchars($info['destination']) ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($info['trip_date']) ?></p>
    <p><strong>Seat:</strong> <?= htmlspecialchars($info['seat_number']) ?> (<?= htmlspecialchars($info['seat_pref']) ?>)</p>
    <p><strong>Payment:</strong> <?= htmlspecialchars($info['payment_method']) ?></p>
    <p><strong>Fare:</strong> ₱<?= htmlspecialchars($info['total_fare']) ?></p>
    <a href="booking.php" style="color:#fff;background:#d32f2f;padding:10px 20px;border-radius:8px;text-decoration:none;">Back to Home</a>
  </div>
</body>
</html>

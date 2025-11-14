<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user'])) header('Location:index.php');
$user_id = $_SESSION['user']['id'];
$res = $conn->query("SELECT b.*, f.flight_code, f.origin, f.destination, f.departure FROM bookings b JOIN flights f ON b.flight_id=f.id WHERE b.user_id=$user_id ORDER BY b.booked_at DESC");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>My Bookings</title><link rel="stylesheet" href="style.css"></head><body>
  <div class="container">
    <a class="back" href="dashboard.php">&larr; Back</a>
    <h2>My Bookings</h2>
    <table class="table">
      <tr><th>#</th><th>Flight</th><th>From</th><th>To</th><th>Seats</th><th>Booked At</th></tr>
      <?php $i=1; while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $i++ ?></td>
        <td><?= htmlspecialchars($row['flight_code']) ?></td>
        <td><?= htmlspecialchars($row['origin']) ?></td>
        <td><?= htmlspecialchars($row['destination']) ?></td>
        <td><?= htmlspecialchars($row['seats_booked']) ?></td>
        <td><?= htmlspecialchars($row['booked_at']) ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body></html>
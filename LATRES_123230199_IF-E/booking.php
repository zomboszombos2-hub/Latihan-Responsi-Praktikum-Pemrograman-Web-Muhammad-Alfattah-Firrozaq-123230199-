<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user'])) header('Location:index.php');
$res = $conn->query("SELECT * FROM flights WHERE departure > NOW() AND seats > 0 ORDER BY departure ASC");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Booking</title><link rel="stylesheet" href="style.css"></head><body>
  <div class="container">
    <a class="back" href="dashboard.php">&larr; Back</a>
    <h2>Book a Flight</h2>
    <table class="table">
      <tr><th>#</th><th>Code</th><th>From</th><th>To</th><th>Departure</th><th>Seats</th><th>Price</th><th>Action</th></tr>
      <?php $i=1; while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $i++ ?></td>
        <td><?= htmlspecialchars($row['flight_code']) ?></td>
        <td><?= htmlspecialchars($row['origin']) ?></td>
        <td><?= htmlspecialchars($row['destination']) ?></td>
        <td><?= htmlspecialchars($row['departure']) ?></td>
        <td><?= htmlspecialchars($row['seats']) ?></td>
        <td><?= htmlspecialchars($row['price']) ?></td>
        <td>
          <form method="post" action="booking_process.php" style="display:inline">
            <input type="hidden" name="flight_id" value="<?= $row['id'] ?>">
            <input type="number" name="seats" value="1" min="1" max="<?= $row['seats'] ?>">
            <button class="btn" type="submit">Book</button>
          </form>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body></html>
<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') header('Location:dashboard.php');
$id = (int)($_GET['id'] ?? 0);
$res = $conn->query("SELECT * FROM flights WHERE id=$id");
if($res->num_rows==0){ header('Location:manage_flight.php'); exit; }
$row = $res->fetch_assoc();
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Edit Flight</title><link rel="stylesheet" href="style.css"></head><body>
  <div class="container box">
    <a class="back" href="manage_flight.php">&larr; Back</a>
    <h2>Edit Flight</h2>
    <form method="post" action="edit_flight_process.php">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">
      <label>Flight Code</label><input type="text" name="flight_code" value="<?= htmlspecialchars($row['flight_code']) ?>" required>
      <label>Origin</label><input type="text" name="origin" value="<?= htmlspecialchars($row['origin']) ?>" required>
      <label>Destination</label><input type="text" name="destination" value="<?= htmlspecialchars($row['destination']) ?>" required>
      <label>Departure (YYYY-MM-DD HH:MM:SS)</label><input type="text" name="departure" value="<?= htmlspecialchars($row['departure']) ?>" required>
      <label>Seats</label><input type="number" name="seats" value="<?= htmlspecialchars($row['seats']) ?>" required>
      <label>Price</label><input type="text" name="price" value="<?= htmlspecialchars($row['price']) ?>" required>
      <button class="btn" type="submit">Update</button>
    </form>
  </div>
</body></html>
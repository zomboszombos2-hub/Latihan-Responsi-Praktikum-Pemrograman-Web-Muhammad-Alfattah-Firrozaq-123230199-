<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') header('Location:dashboard.php');
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Add Flight</title><link rel="stylesheet" href="style.css"></head><body>
  <div class="container box">
    <a class="back" href="manage_flight.php">&larr; Back</a>
    <h2>Add Flight</h2>
    <form method="post" action="add_flight_process.php">
      <label>Flight Code</label><input type="text" name="flight_code" required>
      <label>Origin</label><input type="text" name="origin" required>
      <label>Destination</label><input type="text" name="destination" required>
      <label>Departure (YYYY-MM-DD HH:MM:SS)</label><input type="text" name="departure" required>
      <label>Seats</label><input type="number" name="seats" value="100" required>
      <label>Price</label><input type="text" name="price" value="0.00" required>
      <button class="btn" type="submit">Save</button>
    </form>
  </div>
</body></html>
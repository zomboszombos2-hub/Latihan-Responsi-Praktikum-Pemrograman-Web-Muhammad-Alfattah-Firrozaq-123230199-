<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') header('Location:dashboard.php');
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Manage Flights</title><link rel="stylesheet" href="style.css"></head><body>
  <div class="container">
    <a class="back" href="dashboard.php">&larr; Back</a>
    <h2>Manage Flights</h2>
    <a class="btn add" href="add_flight.php">+ Add Flight</a>
    <table class="table">
      <tr><th>#</th><th>Code</th><th>Origin</th><th>Dest</th><th>Departure</th><th>Seats</th><th>Price</th><th>Action</th></tr>
      <?php
      $res = $conn->query("SELECT * FROM flights ORDER BY departure ASC");
      $i=1;
      while($row = $res->fetch_assoc()){
        echo '<tr>';
        echo '<td>'.$i++.'</td>';
        echo '<td>'.htmlspecialchars($row['flight_code']).'</td>';
        echo '<td>'.htmlspecialchars($row['origin']).'</td>';
        echo '<td>'.htmlspecialchars($row['destination']).'</td>';
        echo '<td>'.htmlspecialchars($row['departure']).'</td>';
        echo '<td>'.htmlspecialchars($row['seats']).'</td>';
        echo '<td>'.htmlspecialchars($row['price']).'</td>';
        echo '<td><a class="link" href="edit_flight.php?id='.$row['id'].'">Edit</a> | <a class="link" href="delete_flight.php?id='.$row['id'].'" onclick="return confirm(\'Delete?\')">Delete</a></td>';
        echo '</tr>';
      }
      ?>
    </table>
  </div>
</body></html>
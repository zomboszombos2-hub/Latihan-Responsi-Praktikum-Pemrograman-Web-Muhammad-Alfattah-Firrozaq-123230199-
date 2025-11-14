<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') header('Location:dashboard.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $id=(int)$_POST['id'];
  $fc = $_POST['flight_code']; $o = $_POST['origin']; $d = $_POST['destination'];
  $dep = $_POST['departure']; $seats = (int)$_POST['seats']; $price = (float)$_POST['price'];
  $stmt = $conn->prepare("UPDATE flights SET flight_code=?,origin=?,destination=?,departure=?,seats=?,price=? WHERE id=?");
  $stmt->bind_param('ssssi di', $fc,$o,$d,$dep,$seats,$price,$id);
  // fallback in case bind fails (some PHP versions)
  $sql = "UPDATE flights SET flight_code='". $conn->real_escape_string($fc) ."', origin='". $conn->real_escape_string($o) ."', destination='". $conn->real_escape_string($d) ."', departure='". $conn->real_escape_string($dep) ."', seats=".intval($seats).", price=".floatval($price)." WHERE id=".intval($id);
  if($conn->query($sql)) header('Location:manage_flight.php'); else echo 'Error';
}
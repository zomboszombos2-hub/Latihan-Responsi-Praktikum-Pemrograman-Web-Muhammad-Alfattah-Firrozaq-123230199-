<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') header('Location:dashboard.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $fc = $_POST['flight_code']; $o = $_POST['origin']; $d = $_POST['destination'];
  $dep = $_POST['departure']; $seats = (int)$_POST['seats']; $price = (float)$_POST['price'];
  $stmt = $conn->prepare("INSERT INTO flights (flight_code, origin, destination, departure, seats, price) VALUES (?,?,?,?,?,?)");
  $stmt->bind_param('ssssii',$fc,$o,$d,$dep,$seats,$price);
  if($stmt->execute()) header('Location:manage_flight.php');
  else echo 'Error';
}
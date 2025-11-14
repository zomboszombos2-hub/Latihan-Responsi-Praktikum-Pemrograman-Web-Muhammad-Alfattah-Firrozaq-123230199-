<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user'])) header('Location:index.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $user_id = $_SESSION['user']['id'];
  $flight_id = (int)$_POST['flight_id'];
  $seats = max(1,(int)$_POST['seats']);
  // transaction
  $conn->begin_transaction();
  $res = $conn->query("SELECT seats FROM flights WHERE id=$flight_id FOR UPDATE");
  if(!$res || $res->num_rows==0){ $conn->rollback(); header('Location:booking.php'); exit;}
  $row = $res->fetch_assoc();
  if($row['seats'] < $seats){ $conn->rollback(); header('Location:booking.php'); exit;}
  $stmt = $conn->prepare("INSERT INTO bookings (user_id,flight_id,seats_booked) VALUES (?,?,?)");
  $stmt->bind_param('iii',$user_id,$flight_id,$seats);
  if($stmt->execute()){
    $conn->query("UPDATE flights SET seats=seats-".intval($seats)." WHERE id=".intval($flight_id));
    $conn->commit();
    header('Location:my_bookings.php');
  } else { $conn->rollback(); header('Location:booking.php'); }
}
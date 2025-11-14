<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') header('Location:dashboard.php');
$id = (int)($_GET['id'] ?? 0);
if($id>0){
  $stmt = $conn->prepare("DELETE FROM flights WHERE id=?");
  $stmt->bind_param('i',$id);
  $stmt->execute();
}
header('Location:manage_flight.php');
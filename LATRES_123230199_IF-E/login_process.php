<?php
session_start();
require 'config.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';
  $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
  $stmt->bind_param("s",$username);
  $stmt->execute();
  $res = $stmt->get_result();
  if($row = $res->fetch_assoc()){
    if(password_verify($password, $row['password'])){
      $_SESSION['user'] = ['id'=>$row['id'],'username'=>$row['username'],'role'=>$row['role']];
      header('Location:dashboard.php');
      exit;
    }
  }
  header('Location:index.php?msg=Login+gagal');
} else header('Location:index.php');
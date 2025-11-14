<?php
session_start();
require 'config.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $username = trim($_POST['username']);
  $password = $_POST['password'];
  $role = in_array($_POST['role'], ['admin','user']) ? $_POST['role'] : 'user';
  if($username==='' || $password===''){ header('Location:register.php?err=Invalid+input'); exit; }
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $conn->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
  $stmt->bind_param('sss',$username,$hash,$role);
  if($stmt->execute()){
    header('Location:index.php?msg=Registrasi+berhasil');
  } else {
    header('Location:register.php?err=Gagal+registrasi');
  }
} else header('Location:register.php');
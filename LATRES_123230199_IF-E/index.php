<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Airline</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container box">
    <h2>Login</h2>
    <?php if(isset($_GET['msg'])) echo '<p class="msg">'.htmlspecialchars($_GET['msg']).'</p>'; ?>
    <form method="post" action="login_process.php">
      <label>Username</label>
      <input type="text" name="username" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <button class="btn" type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a class="link" href="register.php">Register</a></p>
  </div>
</body>
</html>
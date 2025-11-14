<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - Airline</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container box">
    <h2>Register</h2>
    <?php if(isset($_GET['err'])) echo '<p class="err">'.htmlspecialchars($_GET['err']).'</p>'; ?>
    <form method="post" action="register_process.php">
      <label>Username</label>
      <input type="text" name="username" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <label>Role</label>
      <select name="role">
        <option value="user">Regular User</option>
        <option value="admin">Admin</option>
      </select>
      <button class="btn" type="submit">Register</button>
    </form>
    <p>Sudah punya akun? <a class="link" href="index.php">Login</a></p>
  </div>
</body>
</html>
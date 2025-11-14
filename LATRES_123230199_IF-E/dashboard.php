<?php session_start(); ?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="container">
    <nav class="nav">
      <a class="nav-brand" href="dashboard.php">Airline</a>
      <div>
        <?php if(isset($_SESSION['user'])): ?>
          <span class="nav-user">Hello, <?=htmlspecialchars($_SESSION['user']['username'])?></span>
          <a class="nav-link" href="manage_flight.php">Manage Flights</a>
          <?php if($_SESSION['user']['role']=='user'): ?>
            <a class="nav-link" href="booking.php">Booking</a>
            <a class="nav-link" href="my_bookings.php">My Bookings</a>
          <?php else: ?>
            <a class="nav-link" href="manage_flight.php">Flights</a>
          <?php endif; ?>
          <a class="nav-link" href="logout.php">Logout</a>
        <?php else: ?>
          <a class="nav-link" href="index.php">Login</a>
        <?php endif; ?>
      </div>
    </nav>

    <main class="main">
      <h1>Dashboard</h1>
      <p>Selamat datang di sistem pemesanan tiket pesawat.</p>
      <section class="card">
        <h3>Quick Actions</h3>
        <div class="grid">
          <a href="manage_flight.php" class="card-btn">Manage Flights</a>
          <a href="booking.php" class="card-btn">Book Ticket</a>
          <a href="my_bookings.php" class="card-btn">My Bookings</a>
        </div>
      </section>
    </main>
  </div>
</body></html>
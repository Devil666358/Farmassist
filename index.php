<?php require_once __DIR__."/config.php"; $user = current_user($pdo); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FarmAssist</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="brand">🌱 FarmAssist</div>
      <nav class="nav">
        <a href="index.php">Home</a>
        <?php if(is_logged_in()): ?>
          <a href="dashboard.php">Dashboard</a>
          <a href="crops.php">Crops</a>
          <a href="expenses.php">Expenses</a>
          <a href="income.php">Income</a>
          <?php if($user && $user['role']==='admin'): ?><a href="admin.php">Admin</a><?php endif; ?>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
          <a href="register.php">Register</a>
        <?php endif; ?>
      </nav>
    </div>

  <div class="grid grid-2">
    <section class="card">
      <h1>Welcome<?php echo $user ? ", ".htmlspecialchars($user['name']) : ""; ?>!</h1>
      <p class="muted">Track your crops, expenses and income in a clean, simple dashboard.</p>
      <?php if(!is_logged_in()): ?>
        <a class="btn btn-primary" href="register.php">Get Started</a>
      <?php else: ?>
        <a class="btn btn-primary" href="dashboard.php">Open Dashboard</a>
      <?php endif; ?>
    </section>
    <section class="card">
      <h2>Quick Tips</h2>
      <ul>
        <li>Use <span class="kbd">Crops</span> to add planting/harvest dates.</li>
        <li>Record costs in <span class="kbd">Expenses</span> by crop.</li>
        <li>Log sales under <span class="kbd">Income</span>.</li>
      </ul>
    </section>
  </div>
    <footer>© 2025 FarmAssist</footer>
  </div>
  <script src="assets/js/script.js"></script>
</body>
</html>

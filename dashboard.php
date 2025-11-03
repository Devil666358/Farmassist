<?php require_once __DIR__."/config.php"; require_login(); $user = current_user($pdo); ?>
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

  
  <div class="grid grid-3">
    <div class="card">
      <h3>Total Crops</h3>
      <?php $c = $pdo->prepare("SELECT COUNT(*) as c FROM crops WHERE user_id=?"); $c->execute([$_SESSION['user_id']]); $row=$c->fetch(); ?>
      <div style="font-size:32px;font-weight:800"><?php echo (int)$row['c']; ?></div>
    </div>
    <div class="card">
      <h3>Total Expenses</h3>
      <?php $c = $pdo->prepare("SELECT COALESCE(SUM(e.amount),0) s FROM expenses e JOIN crops c ON c.id=e.crop_id WHERE c.user_id=?"); $c->execute([$_SESSION['user_id']]); $row=$c->fetch(); ?>
      <div style="font-size:32px;font-weight:800">₹ <?php echo number_format($row['s'],2); ?></div>
    </div>
    <div class="card">
      <h3>Total Income</h3>
      <?php $c = $pdo->prepare("SELECT COALESCE(SUM(i.amount),0) s FROM income i JOIN crops c ON c.id=i.crop_id WHERE c.user_id=?"); $c->execute([$_SESSION['user_id']]); $row=$c->fetch(); ?>
      <div style="font-size:32px;font-weight:800">₹ <?php echo number_format($row['s'],2); ?></div>
    </div>
  </div>

  <?php
    // calculate profit or loss
    $q1 = $pdo->prepare("SELECT COALESCE(SUM(i.amount),0) as income FROM income i JOIN crops c ON c.id=i.crop_id WHERE c.user_id=?");
    $q1->execute([$_SESSION['user_id']]); $inc = (float)$q1->fetch()['income'];
    $q2 = $pdo->prepare("SELECT COALESCE(SUM(e.amount),0) as expense FROM expenses e JOIN crops c ON c.id=e.crop_id WHERE c.user_id=?");
    $q2->execute([$_SESSION['user_id']]); $exp = (float)$q2->fetch()['expense'];
    $profit = $inc - $exp;
  ?>
  <div class="card" style="margin-top:16px;">
    <h3>Profit / Loss</h3>
    <div style="font-size:28px;font-weight:700">
      <?php if($profit>=0): ?>
        <span style="color:green">₹ <?php echo number_format($profit,2); ?> (Profit)</span>
      <?php else: ?>
        <span style="color:red">₹ <?php echo number_format(abs($profit),2); ?> (Loss)</span>
      <?php endif; ?>
    </div>
  </div>

    <footer>© 2025 FarmAssist</footer>
  </div>
  <script src="assets/js/script.js"></script>
</body>
</html>

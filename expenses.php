<?php require_once __DIR__."/config.php"; require_login(); ?>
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

  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;">
      <h2>Expenses</h2>
      <a class="btn btn-primary" href="add_expense.php">Add Expense</a>
    </div>
    <table class="table">
      <thead><tr><th>Crop</th><th>Type</th><th>Amount</th><th>Date</th></tr></thead>
      <tbody>
      <?php
        $st = $pdo->prepare("SELECT e.*, c.crop_name FROM expenses e JOIN crops c ON c.id=e.crop_id WHERE c.user_id=? ORDER BY date DESC");
        $st->execute([$_SESSION['user_id']]);
        foreach($st as $r): ?>
        <tr>
          <td><?php echo htmlspecialchars($r['crop_name']); ?></td>
          <td><?php echo htmlspecialchars($r['expense_type']); ?></td>
          <td>₹ <?php echo number_format($r['amount'],2); ?></td>
          <td><?php echo htmlspecialchars($r['date']); ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
    <footer>© 2025 FarmAssist</footer>
  </div>
  <script src="assets/js/script.js"></script>
</body>
</html>

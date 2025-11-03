<?php require_once __DIR__."/config.php"; require_login(); ?>
<?php
$msg="";
$crops = $pdo->prepare("SELECT id,crop_name FROM crops WHERE user_id=?");
$crops->execute([$_SESSION['user_id']]);
if($_SERVER['REQUEST_METHOD']==='POST'){
  $st=$pdo->prepare("INSERT INTO expenses (crop_id, expense_type, amount, date) VALUES (?,?,?,?)");
  $st->execute([$_POST['crop_id'], $_POST['expense_type'], $_POST['amount'], $_POST['date']]);
  header("Location: expenses.php"); exit;
}
?><?php require_once __DIR__."/config.php"; $user = current_user($pdo); ?>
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

  <div class="card" style="max-width:700px;margin:0 auto;">
    <h2>Add Expense</h2>
    <form method="post">
      <label>Crop</label>
      <select name="crop_id" required>
        <?php foreach($crops as $c): ?>
          <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['crop_name']); ?></option>
        <?php endforeach; ?>
      </select>
      <label>Type</label><input name="expense_type" required>
      <label>Amount</label><input type="number" step="0.01" name="amount" required>
      <label>Date</label><input type="date" name="date" required>
      <div style="margin-top:12px"><button class="btn btn-primary">Save</button></div>
    </form>
  </div>
    <footer>© 2025 FarmAssist</footer>
  </div>
  <script src="assets/js/script.js"></script>
</body>
</html>

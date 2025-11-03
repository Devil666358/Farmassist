<?php require_once __DIR__."/config.php"; require_login();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT * FROM crops WHERE id=? AND user_id=?");
$st->execute([$id, $_SESSION['user_id']]);
$crop = $st->fetch();
if(!$crop){ header("Location: crops.php"); exit; }
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u = $pdo->prepare("UPDATE crops SET crop_name=?,plant_date=?,harvest_date=?,area=?,quantity=?,status=? WHERE id=? AND user_id=?");
  $u->execute([$_POST['crop_name'], $_POST['plant_date'], $_POST['harvest_date'], $_POST['area'], $_POST['quantity'], $_POST['status'], $id, $_SESSION['user_id']]);
  header("Location: crops.php"); exit;
}
?>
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

  <div class="card" style="max-width:700px;margin:0 auto;">
    <h2>Edit Crop</h2>
    <form method="post">
      <label>Crop name</label><input name="crop_name" value="<?php echo htmlspecialchars($crop['crop_name']); ?>" required>
      <label>Plant date</label><input type="date" name="plant_date" value="<?php echo htmlspecialchars($crop['plant_date']); ?>" required>
      <label>Harvest date</label><input type="date" name="harvest_date" value="<?php echo htmlspecialchars($crop['harvest_date']); ?>">
      <label>Area (acre)</label><input type="number" step="0.01" name="area" value="<?php echo htmlspecialchars($crop['area']); ?>">
      <label>Quantity (kg)</label><input type="number" step="0.01" name="quantity" value="<?php echo htmlspecialchars($crop['quantity']); ?>">
      <label>Status</label>
      <select name="status">
        <?php foreach(['Planted','Growing','Harvested'] as $s): ?>
          <option <?php if($crop['status']===$s) echo 'selected'; ?>><?php echo $s; ?></option>
        <?php endforeach; ?>
      </select>
      <div style="margin-top:12px"><button class="btn btn-primary">Update</button></div>
    </form>
  </div>
    <footer>© 2025 FarmAssist</footer>
  </div>
  <script src="assets/js/script.js"></script>
</body>
</html>

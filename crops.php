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
      <h2>Your Crops</h2>
      <a class="btn btn-primary" href="add_crop.php">Add Crop</a>
    </div>
    <table class="table">
      <thead><tr><th>Image</th><th>Name</th><th>Plant</th><th>Harvest</th><th>Area</th><th>Qty</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php
          $st = $pdo->prepare("SELECT * FROM crops WHERE user_id=? ORDER BY plant_date DESC");
          $st->execute([$_SESSION['user_id']]);
          foreach($st as $r): ?>
          <tr>
            <td><?php if(!empty($r['image'])): ?><td><img src="uploads/<?php echo htmlspecialchars($r['image']); ?>" style="height:50px;width:70px;object-fit:cover;border-radius:4px" alt="crop"></td><?php else: ?><td>-</td><?php endif; ?>
            <td><?php echo htmlspecialchars($r['crop_name']); ?></td>
            <td><?php echo htmlspecialchars($r['plant_date']); ?></td>
            <td><?php echo htmlspecialchars($r['harvest_date']); ?></td>
            <td><?php echo htmlspecialchars($r['area']); ?></td>
            <td><?php echo htmlspecialchars($r['quantity']); ?></td>
            <td><span class="badge"><?php echo htmlspecialchars($r['status']); ?></span></td>
            <td><a class="btn" href="edit_crop.php?id=<?php echo (int)$r['id']; ?>">Edit</a></td>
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

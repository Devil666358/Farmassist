<?php require_once __DIR__."/config.php"; require_login(); ?>
<?php
$msg = "";
if($_SERVER['REQUEST_METHOD']==='POST'){
  // handle image upload
  $image_filename = null;
  if(isset($_FILES['image']) && $_FILES['image']['error']===UPLOAD_ERR_OK){
    $tmp = $_FILES['image']['tmp_name'];
    $name = basename($_FILES['image']['name']);
    $ext = pathinfo($name, PATHINFO_EXTENSION);
    $safe = uniqid('img_') . '.' . $ext;
    $dest = __DIR__ . '/uploads/' . $safe;
    if(move_uploaded_file($tmp, $dest)){
      $image_filename = $safe;
    }
  }
  $st = $pdo->prepare("INSERT INTO crops (user_id,crop_name,plant_date,harvest_date,area,quantity,status,image) VALUES (?,?,?,?,?,?,?,?)");
  $st->execute([$_SESSION['user_id'], $_POST['crop_name'], $_POST['plant_date'], $_POST['harvest_date'], $_POST['area'], $_POST['quantity'], $_POST['status'], $image_filename]);
  header("Location: crops.php");
  exit;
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
    <h2>Add Crop</h2>
    <form method="post" enctype="multipart/form-data">
      <label>Crop name</label><input name="crop_name" required>
      <label>Plant date</label><input type="date" name="plant_date" required>
      <label>Harvest date</label><input type="date" name="harvest_date">
      <label>Area (acre)</label><input type="number" step="0.01" name="area">
      <label>Quantity (kg)</label><input type="number" step="0.01" name="quantity">
      <label>Status</label>
      <select name="status">
        <option value="Planted">Planted</option>
        <option value="Growing">Growing</option>
        <option value="Harvested">Harvested</option>
      </select>
       <label>Upload Image</label>
    <input type="file" name="image" accept="image/*">
      <div style="margin-top:12px"><button class="btn btn-primary">Save</button></div>
    </form>
  </div>
    <footer>© 2025 FarmAssist</footer>
  </div>
  <script src="assets/js/script.js"></script>
</body>
</html>

<?php
// index.php - login page
session_start();
require 'config.php';

if(isset($_SESSION['admin'])) {
    header('Location: dashboard.php'); exit;
}

$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    $stmt = $mysqli->prepare("SELECT id, password FROM admins WHERE username = ?");
    $stmt->bind_param('s', $u);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res && $row = $res->fetch_assoc()){
        if(password_verify($p, $row['password'])){
            $_SESSION['admin'] = $u;
            header('Location: dashboard.php'); exit;
        } else $err = 'Invalid credentials';
    } else $err = 'Invalid credentials';
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Library Admin Login</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="center">
<div class="card">
  <h2>Admin Login</h2>
  <?php if($err): ?><p class="error"><?php echo htmlspecialchars($err); ?></p><?php endif; ?>
  <form method="post">
    <label>Username</label>
    <input name="username" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
  </form>
</div>
</body>
</html>

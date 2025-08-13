<?php
session_start();
require 'config.php';
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }

// basic stats
$bq = $mysqli->query("SELECT COUNT(*) as c FROM books")->fetch_assoc()['c'];
$mq = $mysqli->query("SELECT COUNT(*) as c FROM members")->fetch_assoc()['c'];
$borrowed = $mysqli->query("SELECT COUNT(*) as c FROM borrowed_books")->fetch_assoc()['c'];
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Dashboard</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
  <h1>Dashboard</h1>
  <div class="cards">
    <div class="stat">Books<br><strong><?php echo $bq; ?></strong></div>
    <div class="stat">Members<br><strong><?php echo $mq; ?></strong></div>
    <div class="stat">Borrowed<br><strong><?php echo $borrowed; ?></strong></div>
  </div>
  <p>Quick actions:</p>
  <ul>
    <li><a href="books.php">Manage Books</a></li>
    <li><a href="members.php">Manage Members</a></li>
    <li><a href="borrow.php">Borrow / Return</a></li>
  </ul>
</div>
</body>
</html>

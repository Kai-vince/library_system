<?php
session_start(); require 'config.php';
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_member'])){
    $name = $_POST['fullName']; $phone = $_POST['phoneNumber']; $email = $_POST['emailAddress'];
    $stmt = $mysqli->prepare("INSERT INTO members (fullName, phoneNumber, emailAddress) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $name, $phone, $email);
    $stmt->execute();
}

$members = $mysqli->query("SELECT * FROM members ORDER BY created_at DESC");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Members</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
  <h1>Members</h1>
  <form method="post" class="inline-form">
    <input name="fullName" placeholder="Full name" required>
    <input name="phoneNumber" placeholder="Phone">
    <input name="emailAddress" placeholder="Email">
    <button name="add_member" type="submit">Add Member</button>
  </form>

  <table class="table">
    <tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th></tr>
    <?php while($m = $members->fetch_assoc()): ?>
    <tr>
      <td><?php echo $m['id']; ?></td>
      <td><?php echo htmlspecialchars($m['fullName']); ?></td>
      <td><?php echo htmlspecialchars($m['phoneNumber']); ?></td>
      <td><?php echo htmlspecialchars($m['emailAddress']); ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body></html>

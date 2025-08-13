<?php
session_start(); require 'config.php';
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])){
    $title = $_POST['title']; $author = $_POST['author']; $pages = intval($_POST['pages']); $lang = $_POST['language'];
    $stmt = $mysqli->prepare("INSERT INTO books (title, author, pages, language) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssis', $title, $author, $pages, $lang);
    $stmt->execute();
}

$books = $mysqli->query("SELECT * FROM books ORDER BY created_at DESC");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Books</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
  <h1>Books</h1>
  <form method="post" class="inline-form">
    <input name="title" placeholder="Title" required>
    <input name="author" placeholder="Author">
    <input name="pages" placeholder="Pages" type="number">
    <input name="language" placeholder="Language">
    <button name="add_book" type="submit">Add Book</button>
  </form>

  <table class="table">
    <tr><th>ID</th><th>Title</th><th>Author</th><th>Pages</th><th>Language</th><th>Status</th></tr>
    <?php while($b = $books->fetch_assoc()): ?>
    <tr>
      <td><?php echo $b['id']; ?></td>
      <td><?php echo htmlspecialchars($b['title']); ?></td>
      <td><?php echo htmlspecialchars($b['author']); ?></td>
      <td><?php echo $b['pages']; ?></td>
      <td><?php echo htmlspecialchars($b['language']); ?></td>
      <td><?php echo $b['status']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body></html>

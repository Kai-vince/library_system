<?php
session_start(); 
require 'config.php';
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }

// Handle borrow
if(isset($_POST['borrow'])){
    $book_id = intval($_POST['book_id']);
    $member_id = intval($_POST['member_id']);

    // Check if book is available
    $stmt = $mysqli->prepare("SELECT status FROM books WHERE id = ?");
    $stmt->bind_param('i', $book_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res && $book = $res->fetch_assoc()){
        if($book['status'] === 'available'){
            // Insert into borrowed_books
            $stmt2 = $mysqli->prepare("INSERT INTO borrowed_books (book_id, member_id, borrow_date) VALUES (?, ?, CURDATE())");
            $stmt2->bind_param('ii', $book_id, $member_id);
            $stmt2->execute();

            // Update book status
            $stmt3 = $mysqli->prepare("UPDATE books SET status = 'borrowed' WHERE id = ?");
            $stmt3->bind_param('i', $book_id);
            $stmt3->execute();
        } else {
            $error = "Book is not available.";
        }
    }
}

// Handle return
if(isset($_POST['return'])){
    $borrow_id = intval($_POST['borrow_id']);

    // Get book id
    $stmt = $mysqli->prepare("SELECT book_id FROM borrowed_books WHERE id = ?");
    $stmt->bind_param('i', $borrow_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res && $borrow = $res->fetch_assoc()){
        $book_id = $borrow['book_id'];

        // Update borrowed_books return_date
        $stmt2 = $mysqli->prepare("UPDATE borrowed_books SET return_date = CURDATE() WHERE id = ?");
        $stmt2->bind_param('i', $borrow_id);
        $stmt2->execute();

        // Update book status
        $stmt3 = $mysqli->prepare("UPDATE books SET status = 'available' WHERE id = ?");
        $stmt3->bind_param('i', $book_id);
        $stmt3->execute();
    }
}

// Fetch all borrowed books not yet returned
$borrowed_books = $mysqli->query("SELECT bb.id as borrow_id, b.title, m.fullName, bb.borrow_date FROM borrowed_books bb JOIN books b ON bb.book_id = b.id JOIN members m ON bb.member_id = m.id WHERE bb.return_date IS NULL ORDER BY bb.borrow_date DESC");

// Fetch all books available
$books = $mysqli->query("SELECT * FROM books WHERE status = 'available' ORDER BY title");

// Fetch all members
$members = $mysqli->query("SELECT * FROM members ORDER BY fullName");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Borrow / Return Books</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
  <h1>Borrow / Return Books</h1>

  <?php if(isset($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
  <?php endif; ?>

  <h2>Borrow a Book</h2>
  <form method="post" class="inline-form">
    <select name="book_id" required>
      <option value="">Select Book</option>
      <?php while($b = $books->fetch_assoc()): ?>
      <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['title']); ?></option>
      <?php endwhile; ?>
    </select>

    <select name="member_id" required>
      <option value="">Select Member</option>
      <?php while($m = $members->fetch_assoc()): ?>
      <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['fullName']); ?></option>
      <?php endwhile; ?>
    </select>

    <button type="submit" name="borrow">Borrow</button>
  </form>

  <h2>Borrowed Books (Not Returned)</h2>
  <table class="table">
    <tr><th>ID</th><th>Book</th><th>Member</th><th>Borrow Date</th><th>Action</th></tr>
    <?php while($row = $borrowed_books->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['borrow_id']; ?></td>
      <td><?php echo htmlspecialchars($row['title']); ?></td>
      <td><?php echo htmlspecialchars($row['fullName']); ?></td>
      <td><?php echo $row['borrow_date']; ?></td>
      <td>
        <form method="post" style="display:inline;">
          <input type="hidden" name="borrow_id" value="<?php echo $row['borrow_id']; ?>">
          <button type="submit" name="return">Return</button>
        </form>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>

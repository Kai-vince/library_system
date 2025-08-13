<?php
// nav.php
?>
<div class="nav">
  <div class="nav-left">Library System</div>
  <div class="nav-right">
    <span><?php echo htmlspecialchars($_SESSION['admin'] ?? ''); ?></span>
    <a href="logout.php">Logout</a>
  </div>
</div>

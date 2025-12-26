<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php"); // Send them back to login
    exit();
}
?>
<h1>Welcome, Administrator <?php echo $_SESSION['username']; ?></h1>
<?php
session_start();
session_unset();     // Unset all session variables
session_destroy();   // Destroy the session
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logout</title>
  <link rel="stylesheet" href="style1.css">
</head>
<body>
<div class="container">
  <h2>Logout</h2>
  <p>You have been logged out.</p>
  <a href="login.php" class="link">Login Again</a>
</div>
</body>
</html>

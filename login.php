<?php 
include "conn.php"; 

session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Check in STAFF table
    $stmt = $conn->prepare("SELECT StaffID AS UserID, Password FROM STAFF WHERE Username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($userID, $dbPassword);
        $stmt->fetch();

        if ($password === $dbPassword) {
            $_SESSION["UserID"] = $userID;
            header("Location: staff_home.php"); // staff home page
            exit();
        }
    }

    // Check in RUNNER table
    $stmt = $conn->prepare("SELECT RunnerID AS UserID, Password FROM RUNNER WHERE Username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($userID, $dbPassword);
        $stmt->fetch();

        if ($password === $dbPassword) {
            $_SESSION["UserID"] = $userID;
            header("Location: runner_home.php"); // runner home page
            exit();
        }
    }

    // If reached here, login failed
    $error = "Invalid username or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login</title>
  <link rel="stylesheet" href="style1.css" />
</head>
<body>
  <div class="container">
    <h2>Login</h2>
    <?php if ($error): ?>
      <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST" action="">
      <label>Username:</label>
      <input type="text" name="username" required />

      <label>Password:</label>
      <input type="password" name="password" required />

      <button type="submit">Login</button>
      <a href="verify_email.php" class="link">Forgot Password?</a>
      <a href="runner_register.php" class="link">Create a new account</a>
    </form>
  </div>
</body>
</html>

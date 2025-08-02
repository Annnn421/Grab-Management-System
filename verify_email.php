<?php  
include "conn.php";
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emailInput = strtolower(trim($_POST["email"]));

    // Check in RUNNER table
    $stmtRunner = $conn->prepare("SELECT RunnerID FROM RUNNER WHERE LOWER(Email) = ?");
    $stmtRunner->bind_param("s", $emailInput);
    $stmtRunner->execute();
    $stmtRunner->store_result();

    if ($stmtRunner->num_rows === 1) {
        $stmtRunner->bind_result($runnerID);
        $stmtRunner->fetch();
        $_SESSION["UserID"] = $runnerID;
        header("Location: forgot_password.php");
        exit();
    }

    // Check in STAFF table
    $stmtStaff = $conn->prepare("SELECT StaffID FROM STAFF WHERE LOWER(Email) = ?");
    $stmtStaff->bind_param("s", $emailInput);
    $stmtStaff->execute();
    $stmtStaff->store_result();

    if ($stmtStaff->num_rows === 1) {
        $error = "You are not allowed to change password. Please contact admin.";
    } else {
        $error = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify Email</title>
  <link rel="stylesheet" href="style1.css">
</head>
<body>
<div class="container">
  <h2>Verify Email</h2>
  <form method="POST" action="">
    <p>Please enter your email that you used to register.</p>
    <input type="text" name="email" placeholder="Your email" required>
    <button type="submit">Submit</button>
    <a href="login.php" class="link">Back to Login</a>
    <p style="color: red;"><?php echo $error; ?></p>
  </form>
</div>
</body>
</html>

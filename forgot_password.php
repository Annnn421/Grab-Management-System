<?php 
include "conn.php";
session_start();

if (!isset($_SESSION["UserID"])) {
    echo"no user id";
}

$userID = $_SESSION["UserID"];
$securityQuestion = "";
$correctAnswer = "";
$userType = "";

if (str_starts_with($userID, 'S')) {
    $stmt = $conn->prepare("SELECT SSecurityQuestion, SSecurityAnswer FROM STAFF WHERE StaffID = ?");
    $userType = "staff";
} elseif (str_starts_with($userID, 'R')) {
    $stmt = $conn->prepare("SELECT RSecurityQuestion, RSecurityAnswer FROM RUNNER WHERE RunnerID = ?");
    $userType = "runner";
} else {
    die("Invalid user ID.");
}

$stmt->bind_param("s", $userID);
$stmt->execute();
$stmt->bind_result($securityQuestion, $correctAnswer);
$stmt->fetch();
$stmt->close();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userAnswer = strtoupper(trim($_POST["security_answer"]));
    $correctAnswer = strtoupper($correctAnswer);

    if (strcasecmp($userAnswer, $correctAnswer) === 0) {
        // Answer correct
        header("Location: reset_password.php");
        exit();
    } else {
        $error = "Incorrect answer. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="style1.css">
</head>
<body>
<div class="container">
  <h2>Forgot Password</h2>
  <?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>
  <form method="POST" action="">
    <p><b>Security Question:</b> <?= htmlspecialchars($securityQuestion) ?></p>
    <input type="text" name="security_answer" placeholder="Your answer" required>
    <button type="submit">Submit</button>
    <a href="login.php" class="link">Back to Login</a>
  </form>
</div>
</body>
</html>

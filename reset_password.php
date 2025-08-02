<?php 
include "conn.php";
session_start();

if (!isset($_SESSION["UserID"])) {
    die("User not logged in.");
}

$userID = $_SESSION["UserID"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newPassword = $_POST["password"];

    // No hashing, direct update
    $stmt = $conn->prepare("UPDATE RUNNER SET Password = ? WHERE RunnerID = ?");
    $stmt->bind_param("ss", $newPassword, $userID);

    if ($stmt->execute()) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById('resetForm').style.display = 'none';
                    document.getElementById('successMessage').style.display = 'block';
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 3000);
                });
              </script>";
    } else {
        echo "<script>alert('Password reset failed.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="style1.css">
</head>
<body>
<div class="container">
  <h2>Reset Password</h2>
  <form method="post" onsubmit="return validateResetForm()" id="resetForm">
    <label>New Password:</label>
    <input type="password" name="password" id="password" required>
    <div id="passwordWarning" class="warning" style="display:none;">
      Password must be at least 8 characters long and include uppercase, lowercase, number, and special character.
    </div>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password" id="confirm_password" required>
    <div id="confirmWarning" class="warning" style="display:none;">
      Passwords do not match.
    </div>

    <button type="submit">Reset Password</button>
    <a href="login.php" class="link">Back to Login</a>
  </form>
  <p id="successMessage" style="color: green; display: none;">Password reset successful! Redirecting to login...</p>
</div>

<script>
function validateResetForm() {
  const password = document.getElementById('password').value;
  const confirm = document.getElementById('confirm_password').value;
  const passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

  // On submit, do full validation and alert if invalid
  if (password !== confirm) {
    alert("Passwords do not match.");
    return false;
  }

  if (!passwordPattern.test(password)) {
    alert("Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.");
    return false;
  }

  // Simulate success
  document.getElementById('resetForm').style.display = 'none';
  document.getElementById('successMessage').style.display = 'block';

  setTimeout(() => {
    window.location.href = 'login.php';
  }, 3000);

  return true;
}

// Live validation listeners:
document.getElementById('password').addEventListener('input', function () {
  const passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
  const valid = passwordPattern.test(this.value);
  document.getElementById('passwordWarning').style.display = valid ? 'none' : 'block';

  // Also check confirm password to keep in sync
  const confirm = document.getElementById('confirm_password').value;
  document.getElementById('confirmWarning').style.display = (confirm === this.value) ? 'none' : 'block';
});

document.getElementById('confirm_password').addEventListener('input', function () {
  const password = document.getElementById('password').value;
  document.getElementById('confirmWarning').style.display = (this.value === password) ? 'none' : 'block';
});

</script>
</body>
</html>

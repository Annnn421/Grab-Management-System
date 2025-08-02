<?php
include "conn.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = strtoupper(trim($_POST['fullname'])); 
    $email = strtolower(trim($_POST['email'])); 
    $phoneno = $_POST['phoneno'];
    $vehicletype = strtoupper(trim($_POST['vehicletype'])); 
    $model = strtoupper(trim($_POST['model'])); 
    $plateno = strtoupper(trim($_POST['plateno'])); 
    $username = $_POST['username'];
    $password = $_POST['password']; 
    $rsecurityquestion = $_POST['rsecurityquestion'];
    $rsecurityanswer = strtoupper(trim($_POST['rsecurityanswer'])); 

    try {
        // 1. Insert data into RUNNER table
        $stmt = $conn->prepare("INSERT INTO RUNNER 
            (FullName, Email, PhoneNo, VehicleType, Model, PlateNo, Username, Password, RSecurityQuestion, RSecurityAnswer) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssssssssss", 
            $fullname, 
            $email, 
            $phoneno, 
            $vehicletype, 
            $model, 
            $plateno, 
            $username, 
            $password, 
            $rsecurityquestion, 
            $rsecurityanswer
        );
        $stmt->execute();

        // 2. Get last inserted ID
        $newID = $conn->insert_id;

        // 3. Generate RunnerID like R00001
        $runnerID = "R" . str_pad($newID, 5, "0", STR_PAD_LEFT);

        // 4. Update the record with generated RunnerID
        $update = $conn->prepare("UPDATE RUNNER SET RunnerID = ? WHERE ID = ?");
        $update->bind_param("si", $runnerID, $newID);
        $update->execute();

        // 5. Show success message
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('registerForm').style.display = 'none';
                document.getElementById('successMessage').style.display = 'block';
                setTimeout(function() {
                    window.location.href = 'login.php';
                }, 3000);
            });
        </script>";
    } catch (Exception $e) {
        echo "<script>alert('Registration failed: " . $e->getMessage() . "');</script>";
    }

    // Cleanup
    if (isset($stmt)) $stmt->close();
    if (isset($update)) $update->close();
    $conn->close();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Runner Registration</title>
  <link rel="stylesheet" href="style1.css">
  <style>
  </style>
</head>
<body>
<div class="container">
  <h2>Runner Registration</h2>

  <!-- Registration Form -->
  <div id="registerForm">
    <form onsubmit="return validateRegisterForm()" method="post">
      <label>Full Name:</label>
      <input type="text" name="fullname" required>

      <label>Email:</label>
      <input type="email" name="email" id="email" required>
      <div id="emailWarning" class="warning">Please enter a valid email address.</div>

      <label>Phone Number:</label>
      <input type="text" name="phoneno" id="phoneno" required>
      <div id="phoneWarning" class="warning">Format: xxx-xxxxxxx or xxx-xxxxxxxx</div>

      <label>Vehicle Type:</label>
      <input type="text" name="vehicletype" required>

      <label>Model:</label>
      <input type="text" name="model" required>

      <label>Plate Number:</label>
      <input type="text" name="plateno" id="plateno" required>
      <div id="plateWarning" class="warning">
        Plate number must contain only uppercase letters and digits, separated by single spaces.
      </div>

      <label>Username:</label>
      <input type="text" name="username" id="username" required>
      <div id="usernameWarning" class="warning">Only lowercase letters and numbers allowed.</div>

      <label>Password:</label>
      <input type="password" name="password" id="password" required>
      <div id="passwordWarning" class="warning">Password must be 8+ characters, include uppercase, lowercase, number, and special character.</div>

      <label>Confirm Password:</label>
      <input type="password" name="confirm_password" id="confirm_password" required>
      <div id="confirmWarning" class="warning">Passwords do not match.</div>

      <label>Security Question:</label>
      <select name="rsecurityquestion" required>
        <option value="">-- Select a question --</option>
        <option value="What was the name of your first pet?">What was the name of your first pet?</option>
        <option value="What is your favorite food?">What is your favorite food?</option>
        <option value="What is your mother's maiden name?">What is your mother's maiden name?</option>
      </select>

      <label>Security Answer:</label>
      <input type="text" name="rsecurityanswer" required>

      <button type="submit">Register</button>
      <a href="login.php" class="link">Already have an account? Login</a>
    </form>
  </div>

  <!-- Success Message -->
  <div id="successMessage">
    <h3>Registration successful!</h3>
    <p>Redirecting to login page...</p>
  </div>
</div>

<script>
function validateRegisterForm() {
  const email = document.getElementById("email").value;
  const phone = document.getElementById("phoneno").value;
  const plate = document.getElementById("plateno").value;
  const username = document.getElementById("username").value;
  const password = document.getElementById("password").value;
  const confirm = document.getElementById("confirm_password").value;

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const phoneRegex = /^\d{3}-\d{7,8}$/;
  const plateRegex = /^[A-Z0-9]+( [A-Z0-9]+)*$/;
  const usernameRegex = /^[a-z0-9]+$/;
  const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

  // Basic validation checks
  if (!emailRegex.test(email)) return false;
  if (!phoneRegex.test(phone)) return false;
  if (!plateRegex.test(plate)) return false;
  if (!usernameRegex.test(username)) return false;
  if (!passwordRegex.test(password)) return false;
  if (password !== confirm) return false;

  // Show success message, hide form
  document.getElementById("registerForm").style.display = "none";
  document.getElementById("successMessage").style.display = "block";

  setTimeout(() => {
    window.location.href = 'login.php';
  }, 3000);

  return true; // Prevent real form submission
}

// Live validation
document.getElementById("email").addEventListener("input", function () {
  document.getElementById("emailWarning").style.display =
    /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value) ? "none" : "block";
});

document.getElementById("phoneno").addEventListener("input", function () {
  document.getElementById("phoneWarning").style.display =
    /^\d{3}-\d{7,8}$/.test(this.value) ? "none" : "block";
});

document.getElementById("phoneno").addEventListener("input", function() {
  // Replace anything that's NOT digit or dash with empty string
  this.value = this.value.replace(/[^0-9-]/g, '');

  // Also allow only one dash, and force it to be after 3 digits
  if (this.value.length > 0) {
    let parts = this.value.split('-');

    if (parts.length > 2) {
      // More than one dash, keep only first dash
      this.value = parts[0] + '-' + parts.slice(1).join('');
    }

    // Enforce dash after exactly 3 digits (if dash exists)
    if (parts.length === 2) {
      // Remove dash if first part is not exactly 3 digits
      if (parts[0].length !== 3) {
        this.value = parts.join('');
      }
    }
  }
});


document.getElementById("plateno").addEventListener("input", function () {
  const plateRegex = /^[A-Z0-9]+( [A-Z0-9]+)*$/;
  document.getElementById("plateWarning").style.display =
    plateRegex.test(this.value) ? "none" : "block";
});

document.getElementById("username").addEventListener("input", function () {
  document.getElementById("usernameWarning").style.display =
    /^[a-z0-9]+$/.test(this.value) ? "none" : "block";
});

document.getElementById("password").addEventListener("input", function () {
  document.getElementById("passwordWarning").style.display =
    /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/.test(this.value) ? "none" : "block";
});

document.getElementById("confirm_password").addEventListener("input", function () {
  document.getElementById("confirmWarning").style.display =
    this.value === document.getElementById("password").value ? "none" : "block";
});
</script>
</body>
</html>

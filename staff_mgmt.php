<?php
include "conn.php";
session_start();

if (!isset($_SESSION["UserID"])) {
    echo"no user id";
}

$userID = $_SESSION["UserID"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Staff Management</title>
  <link rel="stylesheet" href="header_style.css" />
  <style>
    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
      background: white;
      box-shadow: 0 0 12px rgba(0,0,0,0.1);
      border-radius: 8px;
      font-family: Arial, sans-serif;
    }

    h2 {
      color: green;
      margin-bottom: 20px;
      font-weight: bold;
    }

    input[type="text"] {
      width: 300px;
      padding: 8px 10px;
      margin-bottom: 20px;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    table, th, td {
      border: 1px solid #ccc;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
    }

    th {
      background-color: #d0f0c0;
      color: green;
      font-weight: bold;
    }

    tr:hover {
      background-color: #f1f9f1;
    }
  </style>
</head>
<body>
  <?php include 'staff_header.php'; ?>

  <div class="container">
    <h2>Staff Management</h2>
    <input type="text" id="searchInput" placeholder="Search by Staff ID or Full Name" />

    <table id="staffTable">
      <thead>
        <tr>
          <th>Staff ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Phone Number</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT StaffID, FullName, Email, PhoneNo FROM STAFF ORDER BY ID ASC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["StaffID"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["FullName"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["Email"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["PhoneNo"]) . "</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='4'>No staff members found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <script>
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('staffTable');
    const tbody = table.tBodies[0];

    searchInput.addEventListener('input', function() {
      const filter = this.value.toLowerCase();

      for (let row of tbody.rows) {
        const staffID = row.cells[0].textContent.toLowerCase();
        const fullName = row.cells[1].textContent.toLowerCase();

        if (staffID.includes(filter) || fullName.includes(filter)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      }
    });
  </script>
</body>
</html>

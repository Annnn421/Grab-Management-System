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
  <title>Runner List</title>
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

    .action-btn {
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      width: 70px;
    }

    .edit-btn {
      background-color: #d0f0c0;
      color: green;
    }

    .edit-btn:hover,
    .edit-btn:focus {
      background-color: #d0f0c0;
      box-shadow: 0 2px 5px rgba(0, 128, 0, 0.3);
    }

    .delete-btn {
      background-color: #fdd;
      color: red;
    }

    .delete-btn:hover,
    .delete-btn:focus {
      background-color: #ffcccc;
      box-shadow: 0 2px 5px rgba(255, 0, 0, 0.3);
    }

    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0; top: 0;
      width: 100%; height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
      background-color: #fff;
      margin: 10% auto;
      padding: 20px;
      border-radius: 10px;
      width: 350px;
      position: relative;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }

    .close-btn {
      position: absolute;
      right: 20px;
      top: 10px;
      font-size: 24px;
      color: #888;
      cursor: pointer;
    }



  </style>
</head>
<body>
  <?php include 'runner_header.php'; /* Your header HTML goes here*/ ?>

  <div class="container">
    <h2>Runner List</h2>
    <input type="text" id="searchInput" placeholder="Search by Runner ID or Full Name" />

    <table id="runnerTable">
      <thead>
        <tr>
          <th>Runner ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Phone Number</th>
          <th>Vehicle Type</th>
          <th>Model</th>
          <th>Plate Number</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $sql = "SELECT RunnerID, FullName, Email, PhoneNo, VehicleType, Model, PlateNo FROM RUNNER";
      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($row['RunnerID']) . "</td>";
              echo "<td>" . htmlspecialchars($row['FullName']) . "</td>";
              echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
              echo "<td>" . htmlspecialchars($row['PhoneNo']) . "</td>";
              echo "<td>" . htmlspecialchars($row['VehicleType']) . "</td>";
              echo "<td>" . htmlspecialchars($row['Model']) . "</td>";
              echo "<td>" . htmlspecialchars($row['PlateNo']) . "</td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='7'>No runners found.</td></tr>";
      }
      ?>
      </tbody>

    </table>

  </div>

  <script>
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('runnerTable');
    const tbody = table.tBodies[0];

    searchInput.addEventListener('input', function() {
      const filter = this.value.toLowerCase();

      for (let row of tbody.rows) {
        const runnerID = row.cells[0].textContent.toLowerCase();
        const fullName = row.cells[1].textContent.toLowerCase();

        if (runnerID.includes(filter) || fullName.includes(filter)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      }
    });

  </script>
</body>
</html>

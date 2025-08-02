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
  <title>Runner Management</title>
  <link rel="stylesheet" href="header_style.css" />
  <style>
    .container {
      max-width: 1000px;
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
  <?php include 'staff_header.php'; /* Your header HTML goes here*/ ?>

  <div class="container">
    <h2>Runner Management</h2>
    <input type="text" id="searchInput" placeholder="Search by Runner ID or Full Name" />
    <div id="statusMessage" style="margin-bottom: 20px; padding: 10px; display: none; border-radius: 5px;"></div>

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
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $sql = "SELECT RunnerID, FullName, Email, PhoneNo, VehicleType, Model, PlateNo FROM RUNNER";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . htmlspecialchars($row['RunnerID']) . "</td>";
          echo "<td>" . htmlspecialchars($row['FullName']) . "</td>";
          echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
          echo "<td>" . htmlspecialchars($row['PhoneNo']) . "</td>";
          echo "<td>" . htmlspecialchars($row['VehicleType']) . "</td>";
          echo "<td>" . htmlspecialchars($row['Model']) . "</td>";
          echo "<td>" . htmlspecialchars($row['PlateNo']) . "</td>";
          echo "<td>
                  <button class='action-btn edit-btn'>Edit</button>
                  <button class='action-btn delete-btn'>Delete</button>
                </td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='8'>No runners found.</td></tr>";
      }
      ?>
      </tbody>

    </table>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
      <div class="modal-content">
        <span class="close-btn" id="closeModal">&times;</span>
        <form id="editForm">
          <h3>Edit Runner</h3>
          <label><b>Runner ID (not editable):</b><br>
            <input type="text" id="editRunnerId" disabled>
          </label><br><br>
          
          <label><b>Full Name:</b><br>
            <input type="text" id="editFullName">
          </label><br><br>

          <label><b>Email:</b><br>
            <input type="text" id="editEmail">
            <div id="emailWarning" style="color:red; display:none;">Invalid email format</div>
          </label><br><br>

          <label><b>Phone Number:</b><br>
            <input type="text" id="editPhoneNo">
            <div id="phoneWarning" style="color:red; display:none;">Format: 012-3456789</div>
          </label><br><br>

          <label><b>Vehicle Type:<b><br>
            <input type="text" id="editVehicleType">
          </label><br><br>

          <label><b>Model:</b><br>
            <input type="text" id="editModel">
          </label><br><br>

          <label><b>Plate Number:</b><br>
            <input type="text" id="editPlateNo">
            <div id="plateWarning" style="color:red; display:none;">Invalid plate number</div>
          </label><br><br>

          <button type="button" id="saveBtn" class="action-btn edit-btn">Save</button>
          <button type="button" id="cancelBtn" class="action-btn delete-btn">Cancel</button>
        </form>
      </div>
    </div>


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

    const editModal = document.getElementById("editModal");
    const editForm = document.getElementById("editForm");
    let currentRow = null;

    document.querySelectorAll(".edit-btn").forEach((btn) => {
      btn.addEventListener("click", function () {
        const row = this.closest("tr");
        currentRow = row;

        document.getElementById("editRunnerId").value = row.cells[0].textContent;
        document.getElementById("editFullName").value = row.cells[1].textContent;
        document.getElementById("editEmail").value = row.cells[2].textContent;
        document.getElementById("editPhoneNo").value = row.cells[3].textContent;
        document.getElementById("editVehicleType").value = row.cells[4].textContent;
        document.getElementById("editModel").value = row.cells[5].textContent;
        document.getElementById("editPlateNo").value = row.cells[6].textContent;

        editModal.style.display = "block";
      });
    });

    document.querySelectorAll(".delete-btn").forEach((btn) => {
      btn.addEventListener("click", function () {
        const row = this.closest("tr");
        const runnerID = row.cells[0].textContent;

        if (confirm(`Are you sure you want to delete runner ${runnerID}?`)) {
          fetch("delete_runner.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded"
            },
            body: new URLSearchParams({ RunnerID: runnerID })
          })
          .then(response => response.text())
          .then(result => {
            if (result === "success") {
              showMessage("Runner deleted successfully.", "success");
              setTimeout(() => location.reload(), 8000);
            } else {
              showMessage("Failed to delete runner.", "error");
            }
          });
        }
      });
    });

    document.getElementById("cancelBtn").addEventListener("click", () => {
      editModal.style.display = "none";
      currentRow = null;
    });

    document.getElementById("closeModal").addEventListener("click", () => {
      editModal.style.display = "none";
      currentRow = null;
    });

    window.addEventListener("click", function (event) {
      if (event.target === editModal) {
        editModal.style.display = "none";
        currentRow = null;
      }
    });

    // Live validation for email, phone, and plate number
    const emailInput = document.getElementById("editEmail");
    const phoneInput = document.getElementById("editPhoneNo");
    const plateInput = document.getElementById("editPlateNo");

    const emailWarning = document.getElementById("emailWarning");
    const phoneWarning = document.getElementById("phoneWarning");
    const plateWarning = document.getElementById("plateWarning");

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^\d{3}-\d{7,8}$/;
    const plateRegex = /^[A-Z0-9]+( [A-Z0-9]+)*$/;

    emailInput.addEventListener("input", () => {
      emailWarning.style.display = emailRegex.test(emailInput.value) ? "none" : "block";
    });

    phoneInput.addEventListener("input", () => {
      phoneWarning.style.display = phoneRegex.test(phoneInput.value) ? "none" : "block";
    });

    plateInput.addEventListener("input", () => {
      plateWarning.style.display = plateRegex.test(plateInput.value) ? "none" : "block";
    });

    document.getElementById("saveBtn").addEventListener("click", () => {
      const data = {
        RunnerID: document.getElementById("editRunnerId").value,
        FullName: document.getElementById("editFullName").value,
        Email: document.getElementById("editEmail").value,
        PhoneNo: document.getElementById("editPhoneNo").value,
        VehicleType: document.getElementById("editVehicleType").value,
        Model: document.getElementById("editModel").value,
        PlateNo: document.getElementById("editPlateNo").value
      };

      fetch("edit_runner.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: new URLSearchParams(data)
      })
      .then(response => response.text())
      .then(result => {
        if (result === "success") {
          showMessage("Runner updated successfully.", "success");
          setTimeout(() => location.reload(), 8000);
        } else {
          showMessage("Failed to update runner.", "error");
        }
      });
    });

    function showMessage(message, type = "success") {
      const msgBox = document.getElementById("statusMessage");
      msgBox.textContent = message;
      msgBox.style.display = "block";
      msgBox.style.color = type === "success" ? "green" : "red";
      msgBox.style.backgroundColor = type === "success" ? "#e0ffe0" : "#ffe0e0";

      setTimeout(() => {
        msgBox.style.display = "none";
      }, 8000);
    }


  </script>
</body>
</html>

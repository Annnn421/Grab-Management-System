<?php
include "conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $runnerID = $_POST["RunnerID"];
    $fullName = $_POST["FullName"];
    $email = $_POST["Email"];
    $phoneNo = $_POST["PhoneNo"];
    $vehicleType = $_POST["VehicleType"];
    $model = $_POST["Model"];
    $plateNo = $_POST["PlateNo"];

    $stmt = $conn->prepare("UPDATE RUNNER SET FullName=?, Email=?, PhoneNo=?, VehicleType=?, Model=?, PlateNo=? WHERE RunnerID=?");
    $stmt->bind_param("sssssss", $fullName, $email, $phoneNo, $vehicleType, $model, $plateNo, $runnerID);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }
}
?>

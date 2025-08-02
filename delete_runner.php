<?php
include "conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $runnerID = $_POST["RunnerID"];

    // Use transaction to ensure both deletions succeed together
    $conn->begin_transaction();

    try {
        // 1. Delete related assignments first
        $deleteAssignments = $conn->prepare("DELETE FROM assignment WHERE RunnerID = ?");
        $deleteAssignments->bind_param("s", $runnerID);
        $deleteAssignments->execute();
        $deleteAssignments->close();

        // 2. Then delete the runner
        $deleteRunner = $conn->prepare("DELETE FROM runner WHERE RunnerID = ?");
        $deleteRunner->bind_param("s", $runnerID);
        $deleteRunner->execute();
        $deleteRunner->close();

        // Commit transaction if all successful
        $conn->commit();
        echo "success";
    } catch (Exception $e) {
        // Rollback if any error
        $conn->rollback();
        echo "error";
    }
}
?>

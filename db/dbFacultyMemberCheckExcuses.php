<?php
    include 'db.php'; 

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        $state = $_POST['state'];
        $note = $_POST['note'];

        $sql = "UPDATE ExecusesStudent SET ExecuseState = ?, NoteFacultyMember = ? WHERE ID_ExecusesStudent = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssi', $state, $note, $id);

        if ($stmt->execute()) {
            echo "Execuse updated successfully!";
        } else {
            echo "Error updating execuse: " . $conn->error;
        }

        $stmt->close();
        $conn->close();
    }
?>

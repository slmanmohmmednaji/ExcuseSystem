<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ID_Student = $_POST['ID_Student'];
    $ID_FacultyMember = $_POST['ID_FacultyMember'];
    $is_range = isset($_POST['is_range']) && $_POST['is_range'] === '1' ? 1 : 0;
    $DateFrom = $_POST['DateFrom'];
    $DateTo = isset($_POST['DateTo']) ? $_POST['DateTo'] : null;
    $Note = isset($_POST['Note']) ? $_POST['Note'] : '';

    if (isset($_FILES['FileExcuse']) && $_FILES['FileExcuse']['error'] == 0) {
        $fileTmpPath = $_FILES['FileExcuse']['tmp_name'];
        $fileName = $_FILES['FileExcuse']['name'];
        $fileSize = $_FILES['FileExcuse']['size'];
        $fileType = $_FILES['FileExcuse']['type'];
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        
        $uploadDir = '../ExcusesFiles/';
        
        $sql = "INSERT INTO ExecusesStudent (ID_Student, ID_FacultyMember, is_range, DateFrom, DateTo, ExecuseState, Note) 
                VALUES (?, ?, ?, ?, ?, 'Pending', ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiisss", $ID_Student, $ID_FacultyMember, $is_range, $DateFrom, $DateTo, $Note);
        $stmt->execute();
        
        $ID_ExecusesStudent = $stmt->insert_id;

        $newFileName = $ID_ExecusesStudent . '.' . $fileExtension;
        $dest_path = $uploadDir. $newFileName;
        

        if(move_uploaded_file($fileTmpPath, $dest_path)) {
            $dest_path = 'ExcusesFiles/'. $newFileName;
            $updateSql = "UPDATE ExecusesStudent SET URL_Execuse = ? WHERE ID_ExecusesStudent = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("si", $dest_path, $ID_ExecusesStudent);
            $updateStmt->execute();

            echo "The file has been uploaded and data stored successfully.";
        } else {
            echo "There was an error moving the file to the upload directory.";
        }
        
        $stmt->close();
        $conn->close();
    } else {
        echo "No file uploaded or an error occurred during the upload.";
    }
} else {
    echo "Invalid request.";
}
?>

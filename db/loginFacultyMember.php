<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $passwordInput = $_POST['password'];

    $sql = "SELECT * FROM FacultyMember WHERE EmailFacultyMember='$email' AND PasswordFacultyMember='$passwordInput'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['ID'] = $row['ID_FacultyMember'];
        $_SESSION['NameFacultyMember'] = $row['NameFacultyMember'];
        $_SESSION['EmailFacultyMember'] = $row['EmailFacultyMember'];

        header("Location: ../FacultyMemberProfile.php");
        exit();
    } else {
        echo "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
    }
}
$conn->close();
?>

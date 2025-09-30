<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['NameFacultyMember'];
    $email = $_POST['EmailFacultyMember'];
    $passwordFaculty = $_POST['PasswordFacultyMember'];
    $confirmPassword = $_POST['ConfirmPasswordFacultyMember'];

    if ($passwordFaculty !== $confirmPassword) {
        echo "كلمات المرور غير متطابقة.";
        exit();
    }

    $checkQuery = "SELECT * FROM FacultyMember WHERE EmailFacultyMember='$email'";
    $result = $conn->query($checkQuery);

    if ($result->num_rows > 0) {
        echo "البريد الإلكتروني موجود بالفعل.";
        exit();
    }

    $sql = "INSERT INTO FacultyMember (NameFacultyMember, EmailFacultyMember, PasswordFacultyMember) VALUES ('$name', '$email', '$passwordFaculty')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['ID'] = $conn->insert_id;
        $_SESSION['NameFacultyMember'] = $name;
        $_SESSION['EmailFacultyMember'] = $email;

        header("Location: ../FacultyMemberProfile.php");
        exit();
    } else {
        echo "خطأ: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

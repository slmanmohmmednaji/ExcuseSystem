<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ssn = $_POST['SSN_Student'];
    $name = $_POST['NameStudent'];
    $email = $_POST['EmailStudent'];
    $passwordStudent = $_POST['PasswordStudent'];
    $confirmPassword = $_POST['ConfirmPasswordStudent'];

    if ($passwordStudent !== $confirmPassword) {
        echo "كلمات المرور غير متطابقة.";
        exit();
    }

    $checkQuery = "SELECT * FROM Student WHERE EmailStudent='$email' OR SSN_Student='$ssn'";
    $result = $conn->query($checkQuery);

    if ($result->num_rows > 0) {
        echo "البريد الإلكتروني أو رقم الهوية موجود بالفعل.";
        exit();
    }

    $sql = "INSERT INTO Student (SSN_Student, NameStudent, EmailStudent, PasswordStudent) VALUES ('$ssn', '$name', '$email', '$passwordStudent')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['ID'] = $conn->insert_id;
        $_SESSION['SSN_Student'] = $ssn;
        $_SESSION['NameStudent'] = $name;
        $_SESSION['EmailStudent'] = $email;

        header("Location: ../StudentProfile.php");
        exit();
    } else {
        echo "خطأ: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

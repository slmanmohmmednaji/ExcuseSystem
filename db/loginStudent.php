<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $passwordInput = $_POST['password'];

    $sql = "SELECT * FROM Student WHERE EmailStudent='$email' AND PasswordStudent='$passwordInput'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['ID'] = $row['ID_Student'];
        $_SESSION['SSN_Student'] = $row['SSN_Student'];
        $_SESSION['NameStudent'] = $row['NameStudent'];
        $_SESSION['EmailStudent'] = $row['EmailStudent'];

        header("Location: ../StudentProfile.php");
        exit();
    } else {
        echo "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
    }
}

$conn->close();
?>

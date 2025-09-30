<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['NameContactUs']);
    $email = mysqli_real_escape_string($conn, $_POST['EmailContactUs']);
    $message = mysqli_real_escape_string($conn, $_POST['MessageContactUs']);

    $sql = "INSERT INTO ContactUs (NameContactUs, EmailContactUs, MessageContactUs) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "تم إرسال رسالتك بنجاح!";
    } else {
        echo "خطأ: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>


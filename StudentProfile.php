<?php
session_start();

if (!isset($_SESSION['ID'])) {
    header("Location: Login&Register.php"); 
    exit();
}

$ID = $_SESSION['ID'];
$SSN_Student = $_SESSION['SSN_Student'];
$NameStudent = $_SESSION['NameStudent'];
$EmailStudent = $_SESSION['EmailStudent'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="Bootstrap&icons/css/bootstrap.min.css">
    <link rel="stylesheet" href="Bootstrap&icons/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
        <!-- Navigation Header -->
        <nav class="navbar navbar-expand navbar-warning bg-warning">
            <div class="container-fluid">
                <a class="navbar-brand text-black fw-bold" href="#">Excuse System</a>
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link text-light fw-bold" href="StudentExcuses.php">My Excuses</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light fw-bold" href="UploadExcuses.php">Upload Excuses</a>
                        </li>
                    </ul>
                <a class="btn btn-danger fw-bold text-light" href="db/logout.php">Logout</a>
            </div>
        </nav>
        <!-- Main Section -->
        <section class="container-fluid p-5">
            <div class="container py-5">
                <div class="row">
                    <!-- Welcome Column -->
                    <div class="col-md-5 text-center">
                        <h3 class="text-light fw-bold">Welcome <?php echo $NameStudent;?> - We've Made Things Easier for You</h3>
                        <a href="UploadExcuses.php" class="btn btn-warning fw-bold mt-4 px-5">Send Your Excuses to Your Faculty Member</a>
                    </div>
                    <!-- Info Column -->
                    <div class="col-md-7 text-light">
                        <h2>Information</h2>
                        <ul class="list-unstyled">
                            <li><strong>Student ID:</strong> <?php echo $SSN_Student;?></li>
                            <li><strong>Name:</strong> <?php echo $NameStudent;?></li>
                            <li><strong>Email:</strong> <?php echo $EmailStudent;?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    
        <!-- Footer -->
        <footer class="bg-dark text-light text-center fw-bold py-3">
            <p class="mb-0 text-warning">&copy; 2024 All Rights Reserved</p>
        </footer>
</body>
<script src="Bootstrap&icons/js/bootstrap.bundle.min.js"></script>
<script src="Bootstrap&icons/js/all.min.js"></script>
</html>
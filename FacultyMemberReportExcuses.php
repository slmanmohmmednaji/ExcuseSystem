<?php
session_start();
if (!isset($_SESSION['ID'])) {
    header("Location: Login&Register.php"); 
    exit();
}
$ID = $_SESSION['ID'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Excuses</title>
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
                            <a class="nav-link text-light fw-bold" href="FacultyMemberProfile.php">My Profile</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light fw-bold" href="FacultyMemberCheckExcuses.php">Check Excuses</a>
                        </li>
                    </ul>
                <a class="btn btn-danger fw-bold text-light" href="db/logout.php">Logout</a>
            </div>
        </nav>
        <!-- Main Section -->
        <section class="ShowData container-fluid">
            <div class="SectionTitle">
                <h1 class="text-warning text-center py-3">Report Excuses</h1>
            </div>
            <div class="container text-light">
                <?php
                    include 'db/db.php'; 

                    $sql = "
                        SELECT 
                            e.ID_ExecusesStudent, 
                            s.NameStudent, -- اسم الطالب
                            f.NameFacultyMember, 
                            e.DateFrom, 
                            e.DateTo, 
                            e.ExecuseState, 
                            e.URL_Execuse, 
                            e.Note, 
                            e.NoteFacultyMember
                        FROM 
                            ExecusesStudent e
                        JOIN FacultyMember f ON e.ID_FacultyMember = f.ID_FacultyMember
                        JOIN Student s ON e.ID_Student = s.ID_Student -- الانضمام بجدول الطلاب لجلب اسم الطالب
                        WHERE f.ID_FacultyMember = ?";
                    

                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param('i', $ID);

                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result->num_rows > 0) {
                        echo '<table class="">';
                        echo '<tr>';
                        echo '<th>ID</th>';
                        echo '<th>Student Name</th>';
                        echo '<th>Date From</th>';
                        echo '<th>Date To</th>';
                        echo '<th>State</th>';
                        echo '<th>File</th>';
                        echo '<th>Student Note</th>';
                        echo '<th>Your Note</th>';
                        echo '</tr>';

                        while($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<th>' . $row["ID_ExecusesStudent"] . '</th>';
                            echo '<th>' . $row["NameStudent"] . '</th>';
                            echo '<th>' . $row["DateFrom"] . '</th>';
                            echo '<th>' . $row["DateTo"] . '</th>';
                            echo '<th>' . $row["ExecuseState"] . '</th>';
                            echo '<th><a href="' . $row["URL_Execuse"] . '" target="_blank" class="btn btn-light">View</a></th>';
                            echo '<th>' . $row["Note"] . '</th>';
                            echo '<th>' . $row["NoteFacultyMember"] . '</th>';
                            echo '</tr>';
                        }

                        echo '</table>';
                    } else {
                        echo "No results found.";
                    }

                    $conn->close();
                ?>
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
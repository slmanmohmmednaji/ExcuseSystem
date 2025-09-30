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
    <title>Check Excuses</title>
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
                            <a class="nav-link text-light fw-bold" href="FacultyMemberReportExcuses.php">Report Excuses</a>
                        </li>
                    </ul>
                <a class="btn btn-danger fw-bold text-light" href="db/logout.php">Logout</a>
            </div>
        </nav>
        <!-- Main Section -->
        <section class="ShowData container-fluid">
            <div class="SectionTitle">
                <h1 class="text-warning text-center py-3">Check Excuses</h1>
            </div>
            <div class="container text-light">
            <?php
                include 'db/db.php'; 
                $sql = "
                    SELECT 
                        e.ID_ExecusesStudent, 
                        s.NameStudent, 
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
                    JOIN Student s ON e.ID_Student = s.ID_Student
                    WHERE f.ID_FacultyMember = ? AND e.ExecuseState = 'Pending' ";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param('i', $ID);
                $stmt->execute();
                $result = $stmt->get_result();

                // عرض الجدول
                if ($result->num_rows > 0) {
                    echo '<table class="">';
                    echo '<tr>';
                    echo '<th>ID</th>';
                    echo '<th>Student Name</th>';
                    echo '<th>Date From</th>';
                    echo '<th>Date To</th>';
                    echo '<th>File</th>';
                    echo '<th>Student Note</th>';
                    echo '<th>Write Note</th>';
                    echo '<th>Process</th>';
                    echo '</tr>';

                    while($row = $result->fetch_assoc()) {
                        $id = $row["ID_ExecusesStudent"];
                        echo '<tr>';
                        echo '<th>' . $id . '</th>';
                        echo '<th>' . $row["NameStudent"] . '</th>';
                        echo '<th>' . $row["DateFrom"] . '</th>';
                        echo '<th>' . $row["DateTo"] . '</th>';
                        echo '<th><a href="' . $row["URL_Execuse"] . '" target="_blank" class="btn btn-light">View</a></th>';
                        echo '<th>' . $row["Note"] . '</th>';
                        echo '<th><textarea class="form-control m-2" id="note_' . $id . '"></textarea></th>';
                        echo '<th>
                                <button onclick="processRequest(' . $id . ', \'Approved\')" class="btn">Accept</button>
                                <button onclick="processRequest(' . $id . ', \'Rejected\')" class="btn">Reject</button>
                            </th>';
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
<script>
function processRequest(id, state) {
    var note = document.getElementById('note_' + id).value; 

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "db/dbFacultyMemberCheckExcuses.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            alert(xhr.responseText);
            location.reload(); 
        }
    };
    xhr.send("id=" + id + "&state=" + state + "&note=" + encodeURIComponent(note));
}
</script>

</html>
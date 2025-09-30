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
    <title>Upload Excuses</title>
    <link rel="stylesheet" href="Bootstrap&icons/css/bootstrap.min.css">
    <link rel="stylesheet" href="Bootstrap&icons/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>

    </style>
</head>
<body>
        <!-- Navigation Header -->
        <nav class="navbar navbar-expand-lg navbar-warning bg-warning">
            <div class="container-fluid">
                <a class="navbar-brand text-black fw-bold" href="#">Excuse System</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link text-light fw-bold" href="StudentProfile.php">My Profile</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light fw-bold" href="StudentExcuses.php">My Excuses</a>
                        </li>
                    </ul>
                    <a class="btn btn-danger fw-bold text-light" href="db/logout.php">Logout</a>
                </div>
            </div>
        </nav>
        <!-- Main Section -->
        <section class="UplodeExcuses container-fluid">
            <div class="SectionTitle">
                <h1 class="text-warning text-center py-3">Uplode Excuses</h1>
            </div>
            <div class="container">
                <form action="db/dbUplodeExcuses.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="ID_Student" value="<?php echo $ID; ?>">
                    <table class="text-light">
                        <tr>
                            <th>Faculty Member</th>
                            <th>
                                <?php
                                    include 'db/db.php';

                                    $sql = "SELECT ID_FacultyMember, NameFacultyMember FROM FacultyMember";
                                    $result = $conn->query($sql);

                                    if ($result->num_rows > 0) {
                                        echo '<select class="form-select" name="ID_FacultyMember" required>';
                                        echo '<option selected>Select Faculty Member</option>';
                                        
                                        while($row = $result->fetch_assoc()) {
                                            echo '<option value="' . $row["ID_FacultyMember"] . '">' . $row["NameFacultyMember"] . '</option>';
                                        }
                                        
                                        echo '</select>';
                                    } else {
                                        echo "No faculty members found";
                                    }

                                    $conn->close();
                                ?>
                            </th>
                        </tr>
                        <tr>
                            <th>Is Range</th>
                            <th>
                                <input class="form-check-input" type="radio" name="is_range" id="IsRangeYes" value="1">
                                <label class="form-check-label" for="IsRangeYes">YES</label>
                                <input class="form-check-input" type="radio" name="is_range" id="IsRangeNo" value="0" checked>
                                <label class="form-check-label ms-2" for="IsRangeNo">NO</label>
                            </th>
                        </tr>
                        <tr>
                            <th><label for="FormControlInputDateForm" class="form-label">Date</label></th>
                            <th><input type="date" class="form-control m-2" id="FormControlInputDateForm" name="DateFrom" required></th>
                            <th><label for="FormControlInputDateTo" class="form-label">Date To</label></th>
                            <th><input type="date" class="form-control m-2" id="FormControlInputDateTo" name="DateTo"></th>
                        </tr>
                        <tr>
                            <th><label for="FormControlUploadExcuse" class="form-label">Upload Excuse</label></th>
                            <th><input type="file" class="form-control m-2" id="FormControlUploadExcuse" name="FileExcuse" required></th>
                            <th><label for="FormControlNote" class="form-label">Note</label></th>
                            <th><textarea class="form-control m-2" id="FormControlNote" name="Note"></textarea></th>
                        </tr>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th><input type="submit" class="btn btn-warning fw-bold" value="SUBMIT EXCUSE"></th>
                        </tr>
                    </table>
                </form>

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


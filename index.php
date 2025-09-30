<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>HOME Excuses System</title>
    <link rel="stylesheet" href="Bootstrap&icons/css/bootstrap.min.css">
    <link rel="stylesheet" href="Bootstrap&icons/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=1.3">
</head>

<body>
    <nav class="navbar navbar-expand bg-warning">
        <div class="container-fluid mx-2 fw-bold">
            <a class="navbar-brand text-black logo" href="#">Excuses System</a>
            <div class="login-Register">
                <a class="nav-link text-black" href="Login&Register.html">Login/Register</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero container-fluid p-5">
        <div class="container-fluid py-5 my-5">
            <div class="row">
                <div class="col-8 text-center">
                    <h3 class="text-light fw-bold text-light">Welcome to the Medical Excuses System</h3>
                    <a href="Login&Register.html" class="btn btn-warning fw-bold mt-5 px-5">Login/Register</a>
                </div>
                <div class="col-4 text-right text-light">
                        <h2>Service Features</h2>
                        <ul>
                            <li>Easily and quickly submit your medical excuses.</li>
                            <li>Receive prompt notifications about the status of your requests.</li>
                            <li>User-friendly interface for both students and faculty members.</li>
                        </ul>
                </div>
            </div>

        </div>
    </section>

<hr class="text-light">
    <!-- Contact Section -->
    <section class="contact container-fluid text-center text-warning p-5">
        <div class="container-fluid py-5 my-5">
            <h2 class="titleSection">Contact Us</h2>

            <form action="db/ContactUs.php" method="POST">
                <div class="row py-3">
                    <div class="col fw-bold">
                        <div class="mb-3">
                            <label for="FormControlInputName" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="FormControlInputName" name="NameContactUs" placeholder="Enter name" required>
                        </div>
                    </div>
                    <div class="col fw-bold">
                        <div class="mb-3">
                            <label for="FormControlInputEmail" class="form-label">Your Email</label>
                            <input type="email" class="form-control" id="FormControlInputEmail" name="EmailContactUs" placeholder="Your Email" required>
                        </div>
                    </div>
                    <div class="col fw-bold">
                        <div class="mb-3">
                            <label for="FormControlTextareaMessage" class="form-label">Your Message</label>
                            <textarea class="form-control" id="FormControlTextareaMessage" name="MessageContactUs" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="col-12 fw-bold">
                        <div class="mb-3">
                            <input type="submit" class="btn btn-warning fw-bold" value="Submit your message">
                        </div>
                    </div>
                </div>
            </form>
                

        </div>
    </section>

    <footer class="bg-dark text-light text-center fw-bold py-3">
        <p class="mb-0 text-warning">&copy; 2024 All Rights Reserved</p>
    </footer>

</body>
<script src="Bootstrap&icons/js/bootstrap.bundle.min.js"></script>
<script src="Bootstrap&icons/js/all.min.js"></script>

</html>








<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>About Us - MediBook</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="css/about.css">

</head>
<body>

    <nav>

        <h2 class="logo">MediBook+</h2>

        <ul>

            <li><a href="index.php">Home</a></li>

            <li><a href="doctors.php">Doctors</a></li>

            <li><a href="about.php">About Us</a></li>

            <li><a href="contact.php">Contact</a></li>

            <?php if (isset($_SESSION["patient_id"])): ?>

                <li><a href="my_appointments.php">My Appointments</a></li>

                <li>
                    Welcome,
                    <?php echo htmlspecialchars($_SESSION["patient_name"]); ?>
                </li>

                <li><a href="logout.php">Logout</a></li>

            <?php else: ?>

                <li><a href="login.php">Login</a></li>

                <li><a href="register.php">Register</a></li>

            <?php endif; ?>

        </ul>

    </nav>

    <section class="about-hero">

        <h1>About MediBook</h1>

        <p>Making healthcare appointments simpler and more accessible.</p>

    </section>

    <section class="about-content">

        <div class="about-image">

            <img src="images/doctor.jpg" alt="Healthcare professional">

        </div>

        <div class="about-text">

            <h2>Who We Are</h2>

            <p>
                MediBook is an online doctor appointment booking
                platform designed to simplify the process of
                finding doctors and scheduling consultations.
            </p>

            <p>
                Patients can explore different specializations,
                book appointments, view their booking status
                and manage appointments from one place.
            </p>

            <h2>Our Mission</h2>

            <p>
                Our mission is to make appointment booking
                convenient, accessible and user-friendly through technology.
            </p>

            <a href="doctors.php" class="about-btn">
                Find a Doctor
            </a>

        </div>

    </section>

    <section class="why-us">

        <h2>Why Choose MediBook?</h2>

        <div class="features-container">

            <div class="feature-card">

                <span>🩺</span>

                <h3>Explore Specialists</h3>

                <p>Find doctors from different medical specializations.</p>

            </div>

            <div class="feature-card">

                <span>📅</span>

                <h3>Easy Booking</h3>

                <p>Choose your preferred appointment date and time.</p>

            </div>

            <div class="feature-card">

                <span>🔒</span>

                <h3>Personal Account</h3>

                <p>Access and manage your own appointment records.</p>

            </div>

            <div class="feature-card">

                <span>💻</span>

                <h3>Online Access</h3>

                <p>Manage appointments through a user-friendly website.</p>

            </div>

        </div>

    </section>

    <footer>

        <p>&copy; 2026 MediBook. All rights reserved.</p>

    </footer>

</body>
</html>
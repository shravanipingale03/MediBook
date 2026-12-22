<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediBook</title>
    <link rel="stylesheet" href="css/style.css">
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

                <li>
                    <a href="my_appointments.php">My Appointments</a>
                </li>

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

    <section class="hero">

        <div class="hero-text">

            <h1>Your Health,<br>Our Priority</h1>

            <p>
                Find trusted doctors and book your
                appointments easily from anywhere.
            </p>

            <a href="doctors.php" class="btn">
                Book Appointment
            </a>

        </div>

        <div class="hero-image">
            <img src="images/doctor.jpg" alt="Doctor">
        </div>

    </section>

    <section class="specialties">

        <h2>Find Doctors by Specialization</h2>

        <p>Choose the right specialist for your health.</p>

        <div class="specialty-container">

            <a href="doctors.php?specialty=General"
               class="specialty-card">
                <span>🩺</span>
                <h3>General Physician</h3>
            </a>

            <a href="doctors.php?specialty=Cardiology"
               class="specialty-card">
                <span>❤️</span>
                <h3>Cardiologist</h3>
            </a>

            <a href="doctors.php?specialty=Dentistry"
               class="specialty-card">
                <span>🦷</span>
                <h3>Dentist</h3>
            </a>

            <a href="doctors.php?specialty=Neurology"
               class="specialty-card">
                <span>🧠</span>
                <h3>Neurologist</h3>
            </a>

            <a href="doctors.php?specialty=Pediatrics"
               class="specialty-card">
                <span>👶</span>
                <h3>Pediatrician</h3>
            </a>

            <a href="doctors.php?specialty=Orthopedics"
               class="specialty-card">
                <span>🦴</span>
                <h3>Orthopedic</h3>
            </a>

        </div>

    </section>

    <footer>
        <p>&copy; 2026 MediBook. All rights reserved.</p>
    </footer>

</body>
</html>
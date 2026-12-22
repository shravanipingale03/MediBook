<?php
session_start();
include "db.php";

$categories = [
    "All", "General", "Cardiology", "Dentistry",
    "Neurology", "Pediatrics", "Orthopedics"
];

$specialty = $_GET["specialty"] ?? "All";

if (!in_array($specialty, $categories, true)) {
    $specialty = "All";
}

// Fetch doctors from MySQL
if ($specialty == "All") {

    $sql = "SELECT * FROM doctors ORDER BY id ASC";

    $result = mysqli_query($conn, $sql);

} else {

    $sql = "SELECT * FROM doctors
            WHERE specialty = ?
            ORDER BY id ASC";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $specialty);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Our Doctors - MediBook</title>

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

    <section class="doctors-section">

        <h1>Find Your Doctor</h1>

        <p>Choose a specialist and book your appointment.</p>

        <form method="GET" class="filter-form">

            <select name="specialty">

                <?php foreach ($categories as $category): ?>

                    <option value="<?php echo $category; ?>"
                        <?php echo $specialty == $category ? "selected" : ""; ?>>

                        <?php echo $category; ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit" class="btn">
                Search
            </button>

        </form>

        <div class="doctors-container">

            <?php if (mysqli_num_rows($result) > 0): ?>

                <?php while ($doctor = mysqli_fetch_assoc($result)): ?>

                    <div class="doctor-card">

                        <img src="images/<?php echo htmlspecialchars(basename($doctor['image'])); ?>"
                             alt="<?php echo htmlspecialchars($doctor['name']); ?>">

                        <div class="doctor-info">

                            <h2>
                                <?php echo htmlspecialchars($doctor["name"]); ?>
                            </h2>

                            <h4>
                                <?php echo htmlspecialchars($doctor["specialty"]); ?>
                            </h4>

                            <p>
                                <?php echo htmlspecialchars($doctor["qualification"]); ?>
                            </p>

                            <p>
                                Experience:
                                <?php echo $doctor["experience"]; ?> years
                            </p>

                            <h3>
                                ₹<?php echo $doctor["fees"]; ?> / consultation
                            </h3>

                            <a href="appointment.php?id=<?php echo $doctor['id']; ?>"
                               class="btn">

                                Book Appointment

                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No doctors found for this specialization.</p>

            <?php endif; ?>

        </div>

    </section>

    <footer>

        <p>&copy; 2026 MediBook. All rights reserved.</p>

    </footer>

</body>
</html>

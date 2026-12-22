<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

function getCount($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_row($result);
    return $row[0];
}

$total_patients = getCount($conn,
    "SELECT COUNT(*) FROM patients");

$total_doctors = getCount($conn,
    "SELECT COUNT(*) FROM doctors");

$total_appointments = getCount($conn,
    "SELECT COUNT(*) FROM appointments");

$pending_appointments = getCount($conn,
    "SELECT COUNT(*) FROM appointments WHERE status = 'Pending'");

$confirmed_appointments = getCount($conn,
    "SELECT COUNT(*) FROM appointments WHERE status = 'Confirmed'");

$cancelled_appointments = getCount($conn,
    "SELECT COUNT(*) FROM appointments WHERE status = 'Cancelled'");

$total_messages = getCount($conn,
    "SELECT COUNT(*) FROM contact_messages");
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - MediBook</title>

    <link rel="stylesheet" href="css/admin.css">

</head>

<body>

    <aside class="sidebar">

        <h2>MediBook+</h2>

        <p>Admin Panel</p>

        <a href="admin_dashboard.php" class="active">Dashboard</a>

        <a href="admin_appointments.php">Appointments</a>

        <a href="admin_patients.php">Patients</a>

        <a href="admin_doctors.php">Doctors</a>

        <a href="admin_messages.php">Messages</a>

        <a href="index.php">View Website</a>

        <a href="admin_logout.php">Logout</a>

    </aside>

    <main class="main-content">

        <h1>Admin Dashboard</h1>

        <p class="subtitle">

            Welcome back,
            <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>!

        </p>

        <div class="stats-container">

            <div class="stat-card">

                <span>👥</span>

                <h3>Total Patients</h3>

                <h2><?php echo $total_patients; ?></h2>

            </div>

            <div class="stat-card">

                <span>🩺</span>

                <h3>Total Doctors</h3>

                <h2><?php echo $total_doctors; ?></h2>

            </div>

            <div class="stat-card">

                <span>📅</span>

                <h3>Total Appointments</h3>

                <h2><?php echo $total_appointments; ?></h2>

            </div>

            <div class="stat-card pending">

                <span>⏳</span>

                <h3>Pending Appointments</h3>

                <h2><?php echo $pending_appointments; ?></h2>

            </div>

            <div class="stat-card confirmed">

                <span>✅</span>

                <h3>Confirmed Appointments</h3>

                <h2><?php echo $confirmed_appointments; ?></h2>

            </div>

            <div class="stat-card cancelled">

                <span>❌</span>

                <h3>Cancelled Appointments</h3>

                <h2><?php echo $cancelled_appointments; ?></h2>

            </div>

            <div class="stat-card">

                <span>💬</span>

                <h3>Total Messages</h3>

                <h2><?php echo $total_messages; ?></h2>

            </div>

        </div>

    </main>

</body>
</html>
<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch registered patients
$sql = "SELECT patients.id,
               patients.name,
               patients.email,
               patients.phone,
               patients.created_at,
               COUNT(appointments.id) AS total_appointments
        FROM patients
        LEFT JOIN appointments
        ON patients.id = appointments.patient_id
        GROUP BY patients.id, patients.name,
                 patients.email, patients.phone,
                 patients.created_at
        ORDER BY patients.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Patients - MediBook</title>

    <link rel="stylesheet" href="css/admin.css">

    <link rel="stylesheet" href="css/admin_appointments.css">

</head>

<body>

    <aside class="sidebar">

        <h2>MediBook+</h2>

        <p>Admin Panel</p>

        <a href="admin_dashboard.php">Dashboard</a>

        <a href="admin_appointments.php">Appointments</a>

        <a href="admin_patients.php" class="active">Patients</a>

        <a href="admin_doctors.php">Doctors</a>

        <a href="index.php">View Website</a>

        <a href="admin_logout.php">Logout</a>

    </aside>

    <main class="main-content">

        <h1>Manage Patients</h1>

        <p class="subtitle">
            View all registered patients and their appointment records.
        </p>

        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>Patient ID</th>
                        <th>Full Name</th>
                        <th>Email Address</th>
                        <th>Phone Number</th>
                        <th>Registered On</th>
                        <th>Total Appointments</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>

                        <tr>

                            <td>
                                <?php echo $row["id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["email"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["phone"]); ?>
                            </td>

                            <td>
                                <?php echo date("d M Y", strtotime($row["created_at"])); ?>
                            </td>

                            <td>
                                <?php echo $row["total_appointments"]; ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                    <?php if (mysqli_num_rows($result) == 0): ?>

                        <tr>

                            <td colspan="6" class="empty-state">
                                No registered patients found.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

</body>
</html>
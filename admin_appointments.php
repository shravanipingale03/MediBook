<?php
session_start();
include "db.php";

date_default_timezone_set("Asia/Kolkata");

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

if (empty($_SESSION["admin_token"])) {
    $_SESSION["admin_token"] = bin2hex(random_bytes(32));
}

// Update appointment status
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $appointment_id = filter_input(
        INPUT_POST, "appointment_id", FILTER_VALIDATE_INT
    );

    $status = $_POST["status"] ?? "";

    if (
        $appointment_id &&
        in_array($status, ["Confirmed", "Cancelled"], true) &&
        hash_equals(
            $_SESSION["admin_token"],
            $_POST["admin_token"] ?? ""
        )
    ) {

        $now = date("Y-m-d H:i:s");

        if ($status == "Confirmed") {

            $sql = "UPDATE appointments SET status = ?
                    WHERE id = ?
                    AND status = 'Pending'
                    AND TIMESTAMP(appointment_date, appointment_time) > ?";

        } else {

            $sql = "UPDATE appointments SET status = ?
                    WHERE id = ?
                    AND status IN ('Pending', 'Confirmed')
                    AND TIMESTAMP(appointment_date, appointment_time) > ?";
        }

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "sis", $status, $appointment_id, $now
        );

        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {

            $_SESSION["admin_message"] =
                "Appointment " . strtolower($status) . " successfully!";

        } else {

            $_SESSION["admin_message"] =
                "Unable to update appointment status.";

        }

        mysqli_stmt_close($stmt);
    }

    header("Location: admin_appointments.php");
    exit();
}

// Fetch all appointments
$sql = "SELECT appointments.*,
               patients.name AS patient_name,
               doctors.name AS doctor_name,
               doctors.specialty
        FROM appointments
        INNER JOIN patients
        ON appointments.patient_id = patients.id
        INNER JOIN doctors
        ON appointments.doctor_id = doctors.id
        ORDER BY appointment_date DESC,
                 appointment_time DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Appointments - MediBook</title>

    <link rel="stylesheet" href="css/admin.css">

    <link rel="stylesheet" href="css/admin_appointments.css">

</head>

<body>

    <aside class="sidebar">

        <h2>MediBook+</h2>
        <p>Admin Panel</p>

        <a href="admin_dashboard.php">Dashboard</a>

        <a href="admin_appointments.php" class="active">
            Appointments
        </a>

        <a href="admin_patients.php">Patients</a>

        <a href="admin_doctors.php">Doctors</a>

        <a href="index.php">View Website</a>

        <a href="admin_logout.php">Logout</a>

    </aside>

    <main class="main-content">

        <h1>Manage Appointments</h1>

        <p class="subtitle">
            View, confirm and cancel patient appointments.
        </p>

        <?php if (isset($_SESSION["admin_message"])): ?>

            <div class="notification">

                <?php
                echo htmlspecialchars($_SESSION["admin_message"]);
                unset($_SESSION["admin_message"]);
                ?>

            </div>

        <?php endif; ?>

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>

                        <tr>

                            <td>
                                <?php echo $row["id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["patient_name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["doctor_name"]); ?>
                            </td>

                            <td>
                                <?php echo date("d M Y", strtotime($row["appointment_date"])); ?>
                            </td>

                            <td>
                                <?php echo date("h:i A", strtotime($row["appointment_time"])); ?>
                            </td>

                            <td>

                                <span class="status <?php echo strtolower($row["status"] ?? "pending"); ?>">

                                    <?php echo htmlspecialchars($row["status"] ?? "Pending"); ?>

                                </span>

                            </td>

                            <td>

                                <?php if (
                                    strtotime(
                                        $row["appointment_date"] . " " .
                                        $row["appointment_time"]
                                    ) > time()
                                    && in_array(
                                        $row["status"],
                                        ["Pending", "Confirmed"],
                                        true
                                    )
                                ): ?>

                                    <form method="POST" class="action-form">

                                        <input type="hidden"
                                               name="appointment_id"
                                               value="<?php echo $row['id']; ?>">

                                        <input type="hidden"
                                               name="admin_token"
                                               value="<?php echo htmlspecialchars($_SESSION['admin_token']); ?>">

                                        <?php if ($row["status"] == "Pending"): ?>

                                            <button type="submit"
                                                    name="status"
                                                    value="Confirmed"
                                                    class="confirm-btn">

                                                Confirm

                                            </button>

                                        <?php endif; ?>

                                        <button type="submit"
                                                name="status"
                                                value="Cancelled"
                                                class="cancel-btn"
                                                onclick="return confirm('Cancel this appointment?');">

                                            Cancel

                                        </button>

                                    </form>

                                <?php else: ?>

                                    —

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                    <?php if (mysqli_num_rows($result) == 0): ?>

                        <tr>

                            <td colspan="7" class="empty-state">
                                No appointments found.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

</body>
</html>
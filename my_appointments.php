<?php
session_start();
include "db.php";

date_default_timezone_set("Asia/Kolkata");

if (!isset($_SESSION["patient_id"])) {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION["patient_id"];

if (empty($_SESSION["cancel_token"])) {
    $_SESSION["cancel_token"] = bin2hex(random_bytes(32));
}

// Cancel appointment
if ($_SERVER["REQUEST_METHOD"] == "POST"
    && isset($_POST["cancel"])) {

    $appointment_id = filter_input(
        INPUT_POST, "appointment_id", FILTER_VALIDATE_INT
    );

    if ($appointment_id && hash_equals(
        $_SESSION["cancel_token"],
        $_POST["cancel_token"] ?? ""
    )) {

        $now = date("Y-m-d H:i:s");

        $sql = "UPDATE appointments
                SET status = 'Cancelled'
                WHERE id = ?
                AND patient_id = ?
                AND status IN ('Pending', 'Confirmed')
                AND TIMESTAMP(appointment_date, appointment_time) > ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "iis", $appointment_id, $patient_id, $now
        );

        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {

            $_SESSION["message"] =
                "Appointment cancelled successfully!";

        } else {

            $_SESSION["message"] =
                "This appointment cannot be cancelled.";

        }

        mysqli_stmt_close($stmt);
    }

    header("Location: my_appointments.php");
    exit();
}

// Fetch patient's appointments
$sql = "SELECT appointments.*, doctors.name,
               doctors.specialty, doctors.fees
        FROM appointments
        INNER JOIN doctors
        ON appointments.doctor_id = doctors.id
        WHERE appointments.patient_id = ?
        ORDER BY appointment_date DESC, appointment_time DESC";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $patient_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - MediBook</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

    <nav>

        <h2 class="logo">MediBook+</h2>

        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="doctors.php">Doctors</a></li>
            <li><a href="my_appointments.php">My Appointments</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>

    </nav>

    <div class="dashboard">

        <h1>My Appointments</h1>

        <p class="subtitle">
            Welcome, <?php echo htmlspecialchars($_SESSION["patient_name"]); ?>!
            View and manage your appointments.
        </p>

        <?php if (isset($_SESSION["message"])): ?>

            <div class="notification">

                <?php
                echo htmlspecialchars($_SESSION["message"]);
                unset($_SESSION["message"]);
                ?>

            </div>

        <?php endif; ?>

        <div class="table-container">

            <?php if (mysqli_num_rows($result) > 0): ?>

                <table>

                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Specialization</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Fees</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($row["name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["specialty"]); ?>
                                </td>

                                <td>
                                    <?php echo date("d M Y", strtotime($row["appointment_date"])); ?>
                                </td>

                                <td>
                                    <?php echo date("h:i A", strtotime($row["appointment_time"])); ?>
                                </td>

                                <td>
                                    ₹<?php echo $row["fees"]; ?>
                                </td>

                                <td>

                                    <span class="status <?php echo strtolower($row["status"] ?? "pending"); ?>">
                                        <?php echo htmlspecialchars($row["status"] ?? "Pending"); ?>
                                    </span>

                                </td>

                                <td>

                                    <?php if (
                                        in_array($row["status"], ["Pending", "Confirmed"], true)
                                        && strtotime(
                                            $row["appointment_date"] . " " .
                                            $row["appointment_time"]
                                        ) > time()
                                    ): ?>

                                        <form method="POST"
                                              onsubmit="return confirm('Are you sure you want to cancel this appointment?');">

                                            <input type="hidden"
                                                   name="appointment_id"
                                                   value="<?php echo $row['id']; ?>">

                                            <input type="hidden"
                                                   name="cancel_token"
                                                   value="<?php echo htmlspecialchars($_SESSION['cancel_token']); ?>">

                                            <button type="submit"
                                                    name="cancel"
                                                    class="cancel-btn">
                                                Cancel
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <span class="no-action">—</span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            <?php else: ?>

                <div class="empty-state">

                    <h3>No appointments yet</h3>

                    <p>Book your first appointment with a doctor.</p>

                </div>

            <?php endif; ?>

        </div>

        <a href="doctors.php" class="btn">
            Book New Appointment
        </a>

    </div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
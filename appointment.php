<?php
session_start();
include "db.php";

date_default_timezone_set("Asia/Kolkata");

// Get selected doctor ID
$doctor_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$doctor_id || $doctor_id < 1) {
    header("Location: doctors.php");
    exit();
}

// Check patient login
if (!isset($_SESSION["patient_id"])) {

    $_SESSION["booking_doctor_id"] = $doctor_id;

    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION["patient_id"];

$message = "";
$message_class = "error";

// Fetch doctor details
$sql = "SELECT * FROM doctors WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $doctor_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$doctor = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$doctor) {
    header("Location: doctors.php");
    exit();
}

// Appointment time slots
$slots = [
    "10:00", "10:30", "11:00", "11:30",
    "12:00", "12:30", "15:00", "15:30",
    "16:00", "16:30", "17:00"
];

// Security token
if (empty($_SESSION["booking_token"])) {
    $_SESSION["booking_token"] = bin2hex(random_bytes(32));
}

// Show success message
if (isset($_SESSION["booking_success"])) {

    $message = $_SESSION["booking_success"];
    $message_class = "success";

    unset($_SESSION["booking_success"]);
}

// Book appointment
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $date = $_POST["appointment_date"] ?? "";
    $time = $_POST["appointment_time"] ?? "";

    $valid_date = DateTime::createFromFormat("!Y-m-d", $date);

    if (!hash_equals(
        $_SESSION["booking_token"],
        $_POST["booking_token"] ?? ""
    )) {

        $message = "Invalid request. Please try again.";

    } elseif (
        !$valid_date ||
        $valid_date->format("Y-m-d") !== $date ||
        !in_array($time, $slots, true) ||
        strtotime("$date $time") <= time()
    ) {

        $message = "Please select a valid future date and time.";

    } else {

        mysqli_begin_transaction($conn);

        try {

            // Lock doctor record during booking
            $lock = mysqli_prepare($conn,
                "SELECT id FROM doctors WHERE id = ? FOR UPDATE");

            mysqli_stmt_bind_param($lock, "i", $doctor_id);
            mysqli_stmt_execute($lock);
            mysqli_stmt_store_result($lock);
            mysqli_stmt_close($lock);

            // Check available appointment
            $check_sql = "SELECT id FROM appointments
                          WHERE doctor_id = ?
                          AND appointment_date = ?
                          AND appointment_time = ?
                          AND status IN ('Pending', 'Confirmed')";

            $check = mysqli_prepare($conn, $check_sql);

            mysqli_stmt_bind_param(
                $check, "iss", $doctor_id, $date, $time
            );

            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            $already_booked = mysqli_stmt_num_rows($check) > 0;

            mysqli_stmt_close($check);

            if ($already_booked) {

                mysqli_rollback($conn);

                $message = "This time slot is already booked. Please select another.";

            } else {

                $sql = "INSERT INTO appointments
                        (patient_id, doctor_id,
                         appointment_date, appointment_time, status)
                        VALUES (?, ?, ?, ?, 'Pending')";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt, "iiss",
                    $patient_id, $doctor_id, $date, $time
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                mysqli_commit($conn);

                $_SESSION["booking_success"] =
                    "Appointment booked successfully!";

                header("Location: appointment.php?id=" . $doctor_id);
                exit();
            }

        } catch (Throwable $e) {

            mysqli_rollback($conn);

            $message = "Appointment booking failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Book Appointment - MediBook</title>

    <link rel="stylesheet" href="css/appointment.css">

</head>

<body>

    <div class="appointment-container">

        <h1 class="logo">MediBook+</h1>

        <h2>Book Appointment</h2>

        <p class="subtitle">
            Schedule your consultation with your doctor.
        </p>

        <div class="doctor-profile">

            <img src="images/<?php echo htmlspecialchars(basename($doctor['image'])); ?>"
                 alt="Doctor">

            <div class="doctor-details">

                <h3>
                    <?php echo htmlspecialchars($doctor["name"]); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($doctor["specialty"]); ?>
                </p>

                <p>
                    <?php echo htmlspecialchars($doctor["qualification"]); ?>
                </p>

                <p>
                    Experience: <?php echo $doctor["experience"]; ?> years
                </p>

                <p class="fees">
                    ₹<?php echo $doctor["fees"]; ?> / consultation
                </p>

            </div>

        </div>

        <?php if ($message != ""): ?>

            <div class="message <?php echo $message_class; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="booking_token"
                   value="<?php echo htmlspecialchars($_SESSION['booking_token']); ?>">

            <label for="patient">Patient Name</label>

            <input type="text"
                   id="patient"
                   value="<?php echo htmlspecialchars($_SESSION['patient_name']); ?>"
                   readonly>

            <label for="date">Appointment Date</label>

            <input type="date"
                   id="date"
                   name="appointment_date"
                   min="<?php echo date('Y-m-d'); ?>"
                   required>

            <label for="time">Appointment Time</label>

            <select id="time"
                    name="appointment_time"
                    required>

                <option value="">Select Time</option>

                <?php foreach ($slots as $slot): ?>

                    <option value="<?php echo $slot; ?>">

                        <?php echo date("h:i A", strtotime($slot)); ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">
                Confirm Appointment
            </button>

        </form>

        <a href="my_appointments.php"
           class="dashboard-link">
            View My Appointments
        </a>

        <a href="doctors.php"
           class="back-link">
            &larr; Back to Doctors
        </a>

    </div>

</body>
</html>
<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT id, name, password FROM patients WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $patient = mysqli_fetch_assoc($result);

    if ($patient && password_verify($password, $patient["password"])) {

        session_regenerate_id(true);

        $_SESSION["patient_id"] = $patient["id"];
        $_SESSION["patient_name"] = $patient["name"];

        mysqli_stmt_close($stmt);

        // Redirect to selected doctor's appointment page
        if (isset($_SESSION["booking_doctor_id"])) {

            $doctor_id = (int) $_SESSION["booking_doctor_id"];

            unset($_SESSION["booking_doctor_id"]);

            header("Location: appointment.php?id=" . $doctor_id);

        } else {

            // Normal login redirects to homepage
            header("Location: index.php");

        }

        exit();

    } else {

        $message = "Invalid email or password.";

    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login - MediBook</title>
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>

    <div class="auth-container">

        <h1 class="logo">MediBook+</h1>

        <h2>Welcome Back!</h2>

        <p class="subtitle">
            Login to manage your appointments.
        </p>

        <form method="POST">

            <label for="email">Email Address</label>

            <input type="email"
                   id="email"
                   name="email"
                   placeholder="Enter your email"
                   required>

            <label for="password">Password</label>

            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Enter your password"
                   required>

            <button type="submit">Login</button>

        </form>

        <p class="message"><?php echo htmlspecialchars($message); ?></p>

        <p class="bottom-text">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

        <a href="index.php" class="home-link">
            &larr; Back to Home
        </a>

    </div>

</body>
</html>
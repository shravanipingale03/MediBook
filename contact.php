<?php
session_start();
include "db.php";

$message = "";
$message_class = "error";

if (empty($_SESSION["contact_token"])) {
    $_SESSION["contact_token"] = bin2hex(random_bytes(32));
}

if (isset($_SESSION["contact_success"])) {

    $message = $_SESSION["contact_success"];
    $message_class = "success";

    unset($_SESSION["contact_success"]);
}

// Save contact message
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $user_message = trim($_POST["message"] ?? "");

    if (!hash_equals(
        $_SESSION["contact_token"],
        $_POST["contact_token"] ?? ""
    )) {

        $message = "Invalid request.";

    } elseif (
        $name == "" ||
        strlen($name) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 100 ||
        $subject == "" ||
        strlen($subject) > 150 ||
        $user_message == "" ||
        strlen($user_message) > 3000
    ) {

        $message = "Please enter valid details.";

    } else {

        $sql = "INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ssss",
            $name, $email, $subject, $user_message
        );

        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        $_SESSION["contact_success"] =
            "Your message has been submitted successfully!";

        header("Location: contact.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact Us - MediBook</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="css/contact.css">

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

    <section class="contact-hero">

        <h1>Contact Us</h1>

        <p>Have a question about MediBook? We'd love to hear from you.</p>

    </section>

    <section class="contact-section">

        <div class="contact-info">

            <h2>Get in Touch</h2>

            <p>
                Need help with appointment booking or managing
                your MediBook account? Send us a message.
            </p>

            <div class="info-card">

                <h3>📅 Appointment Assistance</h3>

                <p>Get help with your booking-related questions.</p>

            </div>

            <div class="info-card">

                <h3>👤 Account Support</h3>

                <p>Contact us regarding your registration or login.</p>

            </div>

            <div class="info-card">

                <h3>💬 Feedback</h3>

                <p>Share your experience and suggestions.</p>

            </div>

        </div>

        <div class="contact-form">

            <h2>Send a Message</h2>

            <?php if ($message != ""): ?>

                <div class="contact-message <?php echo $message_class; ?>">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php endif; ?>

            <form method="POST">

                <input type="hidden"
                       name="contact_token"
                       value="<?php echo htmlspecialchars($_SESSION['contact_token']); ?>">

                <label for="name">Full Name</label>

                <input type="text"
                       id="name"
                       name="name"
                       placeholder="Enter your name"
                       maxlength="100"
                       required>

                <label for="email">Email Address</label>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="Enter your email"
                       maxlength="100"
                       required>

                <label for="subject">Subject</label>

                <input type="text"
                       id="subject"
                       name="subject"
                       placeholder="Enter subject"
                       maxlength="150"
                       required>

                <label for="message">Your Message</label>

                <textarea id="message"
                          name="message"
                          rows="5"
                          maxlength="3000"
                          placeholder="Write your message here..."
                          required></textarea>

                <p class="form-note">
                    Please do not include sensitive medical information.
                    This form is not for medical emergencies.
                </p>

                <button type="submit">
                    Send Message
                </button>

            </form>

        </div>

    </section>

    <footer>

        <p>&copy; 2026 MediBook. All rights reserved.</p>

    </footer>

</body>
</html>
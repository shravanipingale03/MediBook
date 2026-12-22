<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch contact messages
$sql = "SELECT id, name, email, subject, message, created_at
        FROM contact_messages
        ORDER BY created_at DESC, id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Messages - MediBook</title>

    <link rel="stylesheet" href="css/admin.css">

    <link rel="stylesheet" href="css/admin_appointments.css">

    <link rel="stylesheet" href="css/admin_messages.css">

</head>
<body>

    <aside class="sidebar">

        <h2>MediBook+</h2>

        <p>Admin Panel</p>

        <a href="admin_dashboard.php">Dashboard</a>

        <a href="admin_appointments.php">Appointments</a>

        <a href="admin_patients.php">Patients</a>

        <a href="admin_doctors.php">Doctors</a>

        <a href="admin_messages.php" class="active">Messages</a>

        <a href="index.php">View Website</a>

        <a href="admin_logout.php">Logout</a>

    </aside>

    <main class="main-content">

        <h1>Contact Messages</h1>

        <p class="subtitle">
            View messages and feedback submitted by users.
        </p>

        <div class="messages-container">

            <?php if (mysqli_num_rows($result) > 0): ?>

                <?php while ($row = mysqli_fetch_assoc($result)): ?>

                    <div class="message-card">

                        <div class="message-header">

                            <h3>
                                <?php echo htmlspecialchars($row["subject"]); ?>
                            </h3>

                            <span class="message-date">

                                <?php echo date(
                                    "d M Y, h:i A",
                                    strtotime($row["created_at"])
                                ); ?>

                            </span>

                        </div>

                        <p class="sender">

                            <strong>From:</strong>

                            <?php echo htmlspecialchars($row["name"]); ?>

                        </p>

                        <p class="sender">

                            <strong>Email:</strong>

                            <?php echo htmlspecialchars($row["email"]); ?>

                        </p>

                        <div class="message-body">

                            <?php echo nl2br(
                                htmlspecialchars($row["message"])
                            ); ?>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="message-card">

                    <h3>No messages yet</h3>

                    <p>
                        Messages submitted through the Contact Us
                        page will appear here.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </main>

</body>
</html>
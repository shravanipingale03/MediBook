<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];

    if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || !preg_match('/^[0-9]{10}$/', $phone)
        || strlen($password) < 8) {

        $message = "Please enter valid details.";

    } else {

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO patients (name, email, phone, password)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ssss", $name, $email, $phone, $password
        );

        try {

            mysqli_stmt_execute($stmt);
            $message = "Registration successful! You can now login.";

        } catch (mysqli_sql_exception $e) {

            $message = "Registration failed. Email may already exist.";

        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration - MediBook</title>
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>

    <div class="auth-container">

        <h1 class="logo">MediBook+</h1>

        <h2>Create Account</h2>

        <p class="subtitle">
            Your journey to better healthcare starts here.
        </p>

        <form method="POST">

            <label for="name">Full Name</label>

            <input type="text"
                   id="name"
                   name="name"
                   placeholder="Enter your full name"
                   required>

            <label for="email">Email Address</label>

            <input type="email"
                   id="email"
                   name="email"
                   placeholder="Enter your email"
                   required>

            <label for="phone">Phone Number</label>

            <input type="tel"
                   id="phone"
                   name="phone"
                   placeholder="Enter your phone number"
                   pattern="[0-9]{10}"
                   required>

            <label for="password">Password</label>

            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Minimum 8 characters"
                   minlength="8"
                   required>

            <button type="submit">Create Account</button>

        </form>

        <p class="message"><?php echo htmlspecialchars($message); ?></p>

        <p class="bottom-text">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

        <a href="index.php" class="home-link">
            &larr; Back to Home
        </a>

    </div>

</body>
</html>
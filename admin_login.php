<?php
session_start();
include "db.php";

$message = "";

if (isset($_SESSION["admin_id"])) {
    header("Location: admin_dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $sql = "SELECT id, username, password
            FROM admins WHERE username = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $username);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin["password"])) {

        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];

        header("Location: admin_dashboard.php");
        exit();

    } else {

        $message = "Invalid username or password.";

    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - MediBook</title>

    <link rel="stylesheet" href="css/auth.css">

</head>
<body>

    <div class="auth-container">

        <h1 class="logo">MediBook+</h1>

        <h2>Admin Login</h2>

        <p class="subtitle">
            Sign in to manage MediBook.
        </p>

        <form method="POST">

            <label for="username">Username</label>

            <input type="text"
                   id="username"
                   name="username"
                   placeholder="Enter admin username"
                   required>

            <label for="password">Password</label>

            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Enter admin password"
                   required>

            <button type="submit">Admin Login</button>

        </form>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <a href="index.php" class="home-link">
            &larr; Back to Website
        </a>

    </div>

</body>
</html>
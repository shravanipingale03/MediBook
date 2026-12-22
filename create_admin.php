<?php
session_start();

// Allow setup only on the local computer
if (!in_array($_SERVER["REMOTE_ADDR"], ["127.0.0.1", "::1"], true)) {
    exit("Access denied.");
}

include "db.php";

$message = "";

// Check whether admin already exists
$result = mysqli_query($conn, "SELECT id FROM admins LIMIT 1");

$admin_exists = mysqli_num_rows($result) > 0;

if (empty($_SESSION["setup_token"])) {
    $_SESSION["setup_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$admin_exists) {

    $username = "admin";
    $password = $_POST["password"] ?? "";

    if (!hash_equals(
        $_SESSION["setup_token"],
        $_POST["setup_token"] ?? ""
    )) {

        $message = "Invalid request.";

    } elseif (strlen($password) < 12) {

        $message = "Password must contain at least 12 characters.";

    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO admins (username, password)
                VALUES (?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ss", $username, $hashed_password
        );

        try {

            mysqli_stmt_execute($stmt);

            $message = "Admin account created successfully!";
            $admin_exists = true;

        } catch (mysqli_sql_exception $e) {

            $message = "Unable to create admin account.";

        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Admin - MediBook</title>
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>

    <div class="auth-container">

        <h1 class="logo">MediBook+</h1>

        <h2>Create Admin Account</h2>

        <?php if (!$admin_exists): ?>

            <form method="POST">

                <input type="hidden"
                       name="setup_token"
                       value="<?php echo htmlspecialchars($_SESSION['setup_token']); ?>">

                <label>Username</label>

                <input type="text" value="admin" readonly>

                <label>Password</label>

                <input type="password"
                       name="password"
                       placeholder="Minimum 12 characters"
                       minlength="12"
                       required>

                <button type="submit">
                    Create Admin
                </button>

            </form>

        <?php else: ?>

            <p>Admin account already exists.</p>

        <?php endif; ?>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

    </div>

</body>
</html>
<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

$categories = [
    "General", "Cardiology", "Dentistry",
    "Neurology", "Pediatrics", "Orthopedics"
];

if (empty($_SESSION["doctor_token"])) {
    $_SESSION["doctor_token"] = bin2hex(random_bytes(32));
}

// Add or update doctor
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) ($_POST["id"] ?? 0);
    $name = trim($_POST["name"] ?? "");
    $specialty = $_POST["specialty"] ?? "";
    $qualification = trim($_POST["qualification"] ?? "");
    $experience = filter_input(
        INPUT_POST, "experience", FILTER_VALIDATE_INT
    );
    $fees = filter_input(
        INPUT_POST, "fees", FILTER_VALIDATE_INT
    );
    $image = trim($_POST["image"] ?? "");

    if (
        !hash_equals(
            $_SESSION["doctor_token"],
            $_POST["doctor_token"] ?? ""
        )
    ) {

        $message = "Invalid request.";

    } elseif (
        $name == "" ||
        strlen($name) > 100 ||
        $qualification == "" ||
        strlen($qualification) > 100 ||
        !in_array($specialty, $categories, true) ||
        $experience === false ||
        $experience === null ||
        $experience < 0 ||
        $fees === false ||
        $fees === null ||
        $fees < 0 ||
        !preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $image) ||
        !is_file(__DIR__ . "/images/" . $image)
    ) {

        $message = "Please enter valid doctor details and image filename.";

    } else {

        if ($id > 0) {

            $sql = "UPDATE doctors
                    SET name = ?, specialty = ?,
                    qualification = ?, experience = ?,
                    fees = ?, image = ?
                    WHERE id = ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt, "sssiisi",
                $name, $specialty, $qualification,
                $experience, $fees, $image, $id
            );

            $_SESSION["doctor_message"] =
                "Doctor details updated successfully!";

        } else {

            $sql = "INSERT INTO doctors
                    (name, specialty, qualification,
                     experience, fees, image)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt, "sssiis",
                $name, $specialty, $qualification,
                $experience, $fees, $image
            );

            $_SESSION["doctor_message"] =
                "Doctor added successfully!";
        }

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: admin_doctors.php");
        exit();
    }
}

// Default form values
$doctor = [
    "id" => 0,
    "name" => "",
    "specialty" => "General",
    "qualification" => "",
    "experience" => "",
    "fees" => "",
    "image" => ""
];

// Fetch doctor for editing
if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM doctors WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $selected = mysqli_fetch_assoc($result);

    if ($selected) {
        $doctor = $selected;
    }

    mysqli_stmt_close($stmt);
}

if (isset($_SESSION["doctor_message"])) {

    $message = $_SESSION["doctor_message"];

    unset($_SESSION["doctor_message"]);
}

$doctors = mysqli_query(
    $conn, "SELECT * FROM doctors ORDER BY id ASC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Doctors - MediBook</title>

    <link rel="stylesheet" href="css/admin.css">

    <link rel="stylesheet" href="css/admin_appointments.css">

    <link rel="stylesheet" href="css/admin_doctors.css">

</head>

<body>

    <aside class="sidebar">

        <h2>MediBook+</h2>
        <p>Admin Panel</p>

        <a href="admin_dashboard.php">Dashboard</a>

        <a href="admin_appointments.php">Appointments</a>

        <a href="admin_patients.php">Patients</a>

        <a href="admin_doctors.php" class="active">Doctors</a>

        <a href="index.php">View Website</a>

        <a href="admin_logout.php">Logout</a>

    </aside>

    <main class="main-content">

        <h1>Manage Doctors</h1>

        <p class="subtitle">
            Add doctors and manage their information.
        </p>

        <?php if ($message != ""): ?>

            <div class="notification">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <div class="doctor-form">

            <h2>
                <?php echo $doctor["id"] ? "Edit Doctor" : "Add New Doctor"; ?>
            </h2>

            <form method="POST">

                <input type="hidden"
                       name="id"
                       value="<?php echo $doctor['id']; ?>">

                <input type="hidden"
                       name="doctor_token"
                       value="<?php echo htmlspecialchars($_SESSION['doctor_token']); ?>">

                <div class="form-grid">

                    <div>

                        <label>Doctor Name</label>

                        <input type="text"
                               name="name"
                               placeholder="Enter doctor name"
                               value="<?php echo htmlspecialchars($doctor['name']); ?>"
                               required>

                    </div>

                    <div>

                        <label>Specialization</label>

                        <select name="specialty" required>

                            <?php foreach ($categories as $category): ?>

                                <option value="<?php echo $category; ?>"
                                    <?php echo $doctor["specialty"] == $category ? "selected" : ""; ?>>

                                    <?php echo $category; ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div>

                        <label>Qualification</label>

                        <input type="text"
                               name="qualification"
                               placeholder="MBBS, MD"
                               value="<?php echo htmlspecialchars($doctor['qualification']); ?>"
                               required>

                    </div>

                    <div>

                        <label>Experience (Years)</label>

                        <input type="number"
                               name="experience"
                               min="0"
                               value="<?php echo $doctor['experience']; ?>"
                               required>

                    </div>

                    <div>

                        <label>Consultation Fees (₹)</label>

                        <input type="number"
                               name="fees"
                               min="0"
                               value="<?php echo $doctor['fees']; ?>"
                               required>

                    </div>

                    <div>

                        <label>Image Filename</label>

                        <input type="text"
                               name="image"
                               placeholder="doctor7.jpg"
                               value="<?php echo htmlspecialchars(basename($doctor['image'])); ?>"
                               required>

                    </div>

                </div>

                <button type="submit" class="save-btn">

                    <?php echo $doctor["id"] ? "Update Doctor" : "Add Doctor"; ?>

                </button>

                <?php if ($doctor["id"]): ?>

                    <a href="admin_doctors.php" class="cancel-edit">
                        Cancel Edit
                    </a>

                <?php endif; ?>

            </form>

        </div>

        <div class="table-container">

            <h2 class="table-heading">All Doctors</h2>

            <table>

                <thead>

                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Qualification</th>
                        <th>Experience</th>
                        <th>Fees</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php while ($row = mysqli_fetch_assoc($doctors)): ?>

                        <tr>

                            <td>

                                <img class="doctor-photo"
                                     src="images/<?php echo htmlspecialchars(basename($row['image'])); ?>"
                                     alt="Doctor">

                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["specialty"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["qualification"]); ?>
                            </td>

                            <td>
                                <?php echo $row["experience"]; ?> years
                            </td>

                            <td>
                                ₹<?php echo $row["fees"]; ?>
                            </td>

                            <td>

                                <a class="edit-btn"
                                   href="admin_doctors.php?edit=<?php echo $row['id']; ?>">

                                    Edit

                                </a>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </main>

</body>
</html>
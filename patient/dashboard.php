
<?php
session_start();

if (!isset($_SESSION["patient_id"])) {
    header("Location: login.php");
    exit;
}

require_once("../config/database.php");

$patient_id = (int)$_SESSION["patient_id"];

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total FROM bookings WHERE patient_id = ?"
);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$total_bookings = $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total FROM bookings
     WHERE patient_id = ? AND status = 'Pending'"
);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$pending_bookings = $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - CareBed</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h2>CareBed</h2>
    <nav>
        <a href="../index.php">Home</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="dashboard-container">

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["patient_name"]); ?>!</h2>

    <p style="text-align:center;">
        Manage your hospital bed bookings from one place.
    </p>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Total Bookings</h3>
            <h2><?php echo (int)$total_bookings; ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Pending Bookings</h3>
            <h2><?php echo (int)$pending_bookings; ?></h2>
        </div>

    </div>

    <h2 style="margin-top:40px;">Patient Services</h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Book a Bed</h3>
            <p>Find and book an available hospital bed.</p>
            <a href="book_bed.php">Book Now</a>
        </div>

        <div class="dashboard-card">
            <h3>My Bookings</h3>
            <p>View or cancel your pending bookings.</p>
            <a href="my_bookings.php">View Bookings</a>
        </div>

        <div class="dashboard-card">
            <h3>My Profile</h3>
            <p>View and update your personal information.</p>
            <a href="profile.php">View Profile</a>
        </div>

        <div class="dashboard-card">
            <h3>Change Password</h3>
            <p>Keep your account secure.</p>
            <a href="change_password.php">Change Password</a>
        </div>

    </div>

</section>

</body>
</html>

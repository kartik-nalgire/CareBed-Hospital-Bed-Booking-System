
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once("../config/database.php");

$patients = $conn->query("SELECT COUNT(*) AS total FROM patients")->fetch_assoc();
$bookings = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc();
$beds = $conn->query("SELECT COUNT(*) AS total FROM beds")->fetch_assoc();
$available = $conn->query("SELECT COUNT(*) AS total FROM beds WHERE status = 'Available'")->fetch_assoc();
$pending = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE status = 'Pending'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CareBed</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h2>CareBed Admin</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="dashboard-container">

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>!</h2>
    <p style="text-align:center;">Hospital Management Overview</p>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Total Patients</h3>
            <h2><?php echo $patients["total"]; ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Bookings</h3>
            <h2><?php echo $bookings["total"]; ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Beds</h3>
            <h2><?php echo $beds["total"]; ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Available Beds</h3>
            <h2><?php echo $available["total"]; ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Pending Bookings</h3>
            <h2><?php echo $pending["total"]; ?></h2>
        </div>

    </div>

    <h2 style="margin-top:40px;">Management</h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Manage Patients</h3>
            <p>View all registered patients.</p>
            <a href="patients.php">View Patients</a>
        </div>

        <div class="dashboard-card">
            <h3>Manage Beds</h3>
            <p>Add, edit and delete hospital beds.</p>
            <a href="manage_beds.php">Manage Beds</a>
        </div>

        <div class="dashboard-card">
            <h3>Manage Bookings</h3>
            <p>Confirm or cancel patient bookings.</p>
            <a href="bookings.php">Manage Bookings</a>
        </div>

    </div>

</section>

</body>
</html>

<?php
$conn->close();
?>

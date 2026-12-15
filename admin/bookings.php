
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once("../config/database.php");

$sql = "SELECT bookings.id, patients.name, patients.email,
               beds.bed_number, beds.ward_type,
               bookings.booking_date, bookings.status
        FROM bookings
        JOIN patients ON bookings.patient_id = patients.id
        JOIN beds ON bookings.bed_id = beds.id
        ORDER BY bookings.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Bookings - CareBed Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h2>CareBed Admin</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="patients.php">Patients</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="beds">
    <h2>All Bed Bookings</h2>

    <div style="overflow-x:auto;">
        <table border="1" cellpadding="12" cellspacing="0"
               style="width:100%; background:white;">

            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Email</th>
                <th>Bed Number</th>
                <th>Ward</th>
                <th>Booking Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while ($booking = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo (int)$booking["id"]; ?></td>
                <td><?php echo htmlspecialchars($booking["name"]); ?></td>
                <td><?php echo htmlspecialchars($booking["email"]); ?></td>
                <td><?php echo htmlspecialchars($booking["bed_number"]); ?></td>
                <td><?php echo htmlspecialchars($booking["ward_type"]); ?></td>
                <td><?php echo htmlspecialchars($booking["booking_date"]); ?></td>
                <td><?php echo htmlspecialchars($booking["status"]); ?></td>
                <td>
    <?php if ($booking["status"] === "Pending"): ?>

        <form action="update_booking.php" method="POST">
            <input type="hidden" name="booking_id"
                   value="<?php echo (int)$booking["id"]; ?>">

            <button type="submit" name="status"
                    value="Confirmed">Confirm</button>

            <button type="submit" name="status"
                    value="Cancelled">Cancel</button>
        </form>

    <?php else: ?>
        No Action
    <?php endif; ?>
</td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>
</section>

</body>
</html>

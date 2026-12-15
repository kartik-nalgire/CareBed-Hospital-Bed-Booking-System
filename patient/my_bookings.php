
<?php
session_start();

if (!isset($_SESSION["patient_id"])) {
    header("Location: login.php");
    exit;
}

require_once("../config/database.php");

$patient_id = (int)$_SESSION["patient_id"];

$stmt = $conn->prepare(
    "SELECT b.id, b.booking_date, b.discharge_date, b.status,
            beds.bed_number, beds.ward_type, beds.price_per_day
     FROM bookings b
     JOIN beds ON b.bed_id = beds.id
     WHERE b.patient_id = ?
     ORDER BY b.id DESC"
);

$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - CareBed</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h2>CareBed</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="book_bed.php">Book a Bed</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="beds">
    <h2>My Bookings</h2>

    <?php if (isset($_GET["cancelled"])): ?>
        <?php if ($_GET["cancelled"] === "1"): ?>
            <p>Booking cancelled successfully!</p>
        <?php else: ?>
            <p>Unable to cancel this booking.</p>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>

        <div class="bed-container">

        <?php while ($booking = $result->fetch_assoc()): ?>

            <div class="bed-card">

                <h3>Bed: <?php echo htmlspecialchars($booking["bed_number"]); ?></h3>

                <p>Ward: <?php echo htmlspecialchars($booking["ward_type"]); ?></p>

                <p>Price: ₹<?php echo htmlspecialchars($booking["price_per_day"]); ?> / day</p>

                <p>Booking Date: <?php echo htmlspecialchars($booking["booking_date"]); ?></p>

                <p>Status: <?php echo htmlspecialchars($booking["status"]); ?></p>

                <?php if ($booking["status"] === "Pending"): ?>

                    <form action="cancel_booking.php" method="POST"
                          onsubmit="return confirm('Are you sure you want to cancel this booking?');">

                        <input type="hidden" name="booking_id"
                               value="<?php echo (int)$booking["id"]; ?>">

                        <button type="submit">Cancel Booking</button>

                    </form>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

        </div>

    <?php else: ?>

        <p>You have no bookings yet.</p>

    <?php endif; ?>

</section>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>

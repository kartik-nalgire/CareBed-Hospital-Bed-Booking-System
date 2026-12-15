
<?php
session_start();

if (!isset($_SESSION["patient_id"])) {
    header("Location: login.php");
    exit;
}

require_once("../config/database.php");

$sql = "SELECT * FROM beds WHERE status = 'Available'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Bed - CareBed</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h2>CareBed</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="beds">
    <h2>Available Hospital Beds</h2>

    <div class="bed-container">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($bed = $result->fetch_assoc()): ?>

                <div class="bed-card">
                    <h3><?php echo htmlspecialchars($bed["bed_number"]); ?></h3>

                    <p>Ward: <?php echo htmlspecialchars($bed["ward_type"]); ?></p>

                    <p>Price: ₹<?php echo htmlspecialchars($bed["price_per_day"]); ?> / day</p>

                    <form action="booking_process.php" method="POST">
                        <input type="hidden" name="bed_id"
                               value="<?php echo (int)$bed["id"]; ?>">

                        <button type="submit" class="btn">Book Now</button>
                    </form>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No beds available currently.</p>

        <?php endif; ?>

    </div>
</section>

</body>
</html>

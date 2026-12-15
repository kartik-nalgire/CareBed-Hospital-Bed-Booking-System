
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_beds.php");
    exit();
}

$bed_id = filter_input(INPUT_POST, "bed_id", FILTER_VALIDATE_INT);

if (!$bed_id) {
    header("Location: manage_beds.php");
    exit();
}

// Delete only beds that have no booking history.
$stmt = $conn->prepare(
    "DELETE FROM beds
     WHERE id = ?
     AND NOT EXISTS (
         SELECT 1 FROM bookings WHERE bookings.bed_id = beds.id
     )"
);

$stmt->bind_param("i", $bed_id);
$stmt->execute();

$deleted = $stmt->affected_rows;
$stmt->close();

$conn->close();

header("Location: manage_beds.php?deleted=" . ($deleted ? "1" : "0"));
exit();
?>

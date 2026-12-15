
<?php
session_start();

if (!isset($_SESSION["patient_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: my_bookings.php");
    exit();
}

$booking_id = filter_input(INPUT_POST, "booking_id", FILTER_VALIDATE_INT);
$patient_id = $_SESSION["patient_id"];

if (!$booking_id) {
    header("Location: my_bookings.php");
    exit();
}

$conn->begin_transaction();

try {
    $stmt = $conn->prepare(
        "SELECT bed_id FROM bookings
         WHERE id = ? AND patient_id = ? AND status = 'Pending'
         FOR UPDATE"
    );

    $stmt->bind_param("ii", $booking_id, $patient_id);
    $stmt->execute();

    $booking = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$booking) {
        throw new Exception("Booking cannot be cancelled.");
    }

    $update = $conn->prepare(
        "UPDATE bookings SET status = 'Cancelled'
         WHERE id = ? AND patient_id = ?"
    );
    $update->bind_param("ii", $booking_id, $patient_id);
    $update->execute();
    $update->close();

    $bed = $conn->prepare(
        "UPDATE beds SET status = 'Available' WHERE id = ?"
    );
    $bed->bind_param("i", $booking["bed_id"]);
    $bed->execute();
    $bed->close();

    $conn->commit();

    header("Location: my_bookings.php?cancelled=1");
    exit();

} catch (Exception $e) {
    $conn->rollback();
    header("Location: my_bookings.php?cancelled=0");
    exit();
}
?>


<?php
session_start();
require_once("../config/database.php");

if (!isset($_SESSION["patient_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: book_bed.php");
    exit;
}

$patient_id = (int)$_SESSION["patient_id"];
$bed_id = filter_input(INPUT_POST, "bed_id", FILTER_VALIDATE_INT);

if (!$bed_id || $bed_id < 1) {
    die("Invalid bed selection.");
}

$conn->begin_transaction();

try {
    $stmt = $conn->prepare(
        "UPDATE beds SET status = 'Booked'
         WHERE id = ? AND status = 'Available'"
    );
    $stmt->bind_param("i", $bed_id);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new Exception("This bed is no longer available.");
    }

    $booking_date = date("Y-m-d");

    $stmt2 = $conn->prepare(
        "INSERT INTO bookings (patient_id, bed_id, booking_date, status)
         VALUES (?, ?, ?, 'Pending')"
    );
    $stmt2->bind_param("iis", $patient_id, $bed_id, $booking_date);
    $stmt2->execute();

    $conn->commit();

    echo "Bed booking request submitted successfully!";

    $stmt->close();
    $stmt2->close();

} catch (Throwable $e) {
    $conn->rollback();
    http_response_code(400);
    echo htmlspecialchars($e->getMessage());
}
?>

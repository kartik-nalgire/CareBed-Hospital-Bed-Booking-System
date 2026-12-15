
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once("../config/database.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: bookings.php");
    exit;
}

$booking_id = filter_input(INPUT_POST, "booking_id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

if (!$booking_id || !in_array($status, ["Confirmed", "Cancelled"], true)) {
    die("Invalid booking details.");
}

$conn->begin_transaction();

try {
    $stmt = $conn->prepare(
        "SELECT bed_id, status FROM bookings WHERE id = ? FOR UPDATE"
    );
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();

    $booking = $stmt->get_result()->fetch_assoc();

    if (!$booking) {
        throw new Exception("Booking not found.");
    }

    $bed_id = (int)$booking["bed_id"];
    $old_status = $booking["status"];

    if ($old_status === "Cancelled") {
        throw new Exception("This booking is already cancelled.");
    }

    if ($status === "Confirmed" && $old_status !== "Pending") {
        throw new Exception("This booking cannot be confirmed.");
    }

    $update = $conn->prepare(
        "UPDATE bookings SET status = ? WHERE id = ?"
    );
    $update->bind_param("si", $status, $booking_id);
    $update->execute();

    if ($status === "Cancelled") {
        $bed = $conn->prepare(
            "UPDATE beds SET status = 'Available' WHERE id = ?"
        );
        $bed->bind_param("i", $bed_id);
        $bed->execute();
        $bed->close();
    }

    $conn->commit();

    header("Location: bookings.php?updated=1");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    http_response_code(400);
    echo htmlspecialchars($e->getMessage());
}

?>

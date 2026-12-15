
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $bed_number = trim($_POST["bed_number"]);
    $ward_type = $_POST["ward_type"];
    $price = $_POST["price"];

    if ($bed_number !== "" && $price > 0) {

        $stmt = $conn->prepare(
            "INSERT INTO beds (bed_number, ward_type, price_per_day, status)
             VALUES (?, ?, ?, 'Available')"
        );

        $stmt->bind_param("ssd", $bed_number, $ward_type, $price);

        if ($stmt->execute()) {
            $message = "New bed added successfully!";
        } else {
            $message = "Error: Bed number may already exist.";
        }

        $stmt->close();

    } else {
        $message = "Please enter valid details.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Bed - CareBed</title>
</head>
<body>

<h2>Add New Hospital Bed</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Bed Number:</label><br>
    <input type="text" name="bed_number" required>
    <br><br>

    <label>Ward Type:</label><br>
    <select name="ward_type" required>
        <option value="General">General</option>
        <option value="Private">Private</option>
        <option value="ICU">ICU</option>
    </select>
    <br><br>

    <label>Price Per Day (₹):</label><br>
    <input type="number" name="price" min="1" required>
    <br><br>

    <button type="submit">Add Bed</button>

</form>

<br>
<a href="manage_beds.php">Back to Manage Beds</a>

</body>
</html>


<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$bed_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$bed_id) {
    header("Location: manage_beds.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM beds WHERE id = ?");
$stmt->bind_param("i", $bed_id);
$stmt->execute();

$result = $stmt->get_result();
$bed = $result->fetch_assoc();
$stmt->close();

if (!$bed) {
    die("Bed not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $bed_number = trim($_POST["bed_number"]);
    $ward_type = $_POST["ward_type"];
    $price = filter_input(INPUT_POST, "price", FILTER_VALIDATE_FLOAT);

    if (
        $bed_number !== "" &&
        in_array($ward_type, ["General", "Private", "ICU"], true) &&
        $price !== false && $price > 0
    ) {
        $update = $conn->prepare(
            "UPDATE beds
             SET bed_number = ?, ward_type = ?, price_per_day = ?
             WHERE id = ?"
        );

        $update->bind_param(
            "ssdi",
            $bed_number,
            $ward_type,
            $price,
            $bed_id
        );

        if ($update->execute()) {
            header("Location: manage_beds.php?updated=1");
            exit();
        } else {
            $message = "Unable to update bed. Check whether the bed number already exists.";
        }

        $update->close();
    } else {
        $message = "Please enter valid details.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Bed - CareBed</title>
</head>
<body>

<h2>Edit Hospital Bed</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Bed Number:</label><br>
    <input type="text" name="bed_number"
           value="<?php echo htmlspecialchars($bed['bed_number']); ?>"
           required>
    <br><br>

    <label>Ward Type:</label><br>
    <select name="ward_type" required>
        <?php
        foreach (["General", "Private", "ICU"] as $ward):
        ?>
            <option value="<?php echo $ward; ?>"
                <?php echo $bed['ward_type'] === $ward ? 'selected' : ''; ?>>
                <?php echo $ward; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Price Per Day (₹):</label><br>
    <input type="number" name="price" min="1" step="0.01"
           value="<?php echo htmlspecialchars($bed['price_per_day']); ?>"
           required>
    <br><br>

    <button type="submit">Update Bed</button>

</form>

<br>
<a href="manage_beds.php">Back to Manage Beds</a>

</body>
</html>

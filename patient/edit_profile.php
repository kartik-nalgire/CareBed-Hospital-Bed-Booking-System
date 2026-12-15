
<?php
session_start();

if (!isset($_SESSION["patient_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$patient_id = $_SESSION["patient_id"];
$message = "";

$stmt = $conn->prepare(
    "SELECT name, email, phone, age, gender
     FROM patients WHERE id = ?"
);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$patient) {
    die("Patient not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $phone = trim($_POST["phone"]);
    $age = filter_input(INPUT_POST, "age", FILTER_VALIDATE_INT);
    $gender = $_POST["gender"];

    if (
        $phone !== "" &&
        $age !== false && $age >= 1 && $age <= 120 &&
        in_array($gender, ["Male", "Female", "Other"], true)
    ) {
        $update = $conn->prepare(
            "UPDATE patients
             SET phone = ?, age = ?, gender = ?
             WHERE id = ?"
        );

        $update->bind_param("sisi", $phone, $age, $gender, $patient_id);

        if ($update->execute()) {
            header("Location: profile.php?updated=1");
            exit();
        } else {
            $message = "Unable to update profile.";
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
    <title>Edit Profile - CareBed</title>
</head>
<body>

<h2>Edit My Profile</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Name:</label><br>
    <input type="text"
           value="<?php echo htmlspecialchars($patient['name']); ?>"
           disabled>
    <br><br>

    <label>Email:</label><br>
    <input type="email"
           value="<?php echo htmlspecialchars($patient['email']); ?>"
           disabled>
    <br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" maxlength="15"
           value="<?php echo htmlspecialchars($patient['phone']); ?>"
           required>
    <br><br>

    <label>Age:</label><br>
    <input type="number" name="age" min="1" max="120"
           value="<?php echo (int)$patient['age']; ?>"
           required>
    <br><br>

    <label>Gender:</label><br>
    <select name="gender" required>
        <?php foreach (["Male", "Female", "Other"] as $option): ?>
            <option value="<?php echo $option; ?>"
                <?php echo $patient['gender'] === $option ? 'selected' : ''; ?>>
                <?php echo $option; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Update Profile</button>

</form>

<br>
<a href="profile.php">Back to Profile</a>

</body>
</html>

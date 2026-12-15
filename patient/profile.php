
<?php
session_start();

if (!isset($_SESSION["patient_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$patient_id = $_SESSION["patient_id"];

$stmt = $conn->prepare(
    "SELECT name, email, phone, age, gender, created_at
     FROM patients WHERE id = ?"
);

$stmt->bind_param("i", $patient_id);
$stmt->execute();

$result = $stmt->get_result();
$patient = $result->fetch_assoc();

$stmt->close();
$conn->close();

if (!$patient) {
    die("Patient profile not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile - CareBed</title>
</head>
<body>

<h2>My Patient Profile</h2>

<p><strong>Name:</strong>
<?php echo htmlspecialchars($patient["name"]); ?></p>

<p><strong>Email:</strong>
<?php echo htmlspecialchars($patient["email"]); ?></p>

<p><strong>Phone:</strong>
<?php echo htmlspecialchars($patient["phone"]); ?></p>

<p><strong>Age:</strong>
<?php echo htmlspecialchars($patient["age"]); ?></p>

<p><strong>Gender:</strong>
<?php echo htmlspecialchars($patient["gender"]); ?></p>

<p><strong>Registered On:</strong>
<?php echo htmlspecialchars($patient["created_at"]); ?></p>
<br>
<a href="edit_profile.php">Edit My Profile</a>
<br><br>
<br>
<a href="change_password.php">Change Password</a>
<br><br>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>

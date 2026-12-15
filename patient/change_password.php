
<?php
session_start();

if (!isset($_SESSION["patient_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$patient_id = $_SESSION["patient_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    if (strlen($new_password) < 8) {
        $message = "New password must contain at least 8 characters.";
    } elseif ($new_password !== $confirm_password) {
        $message = "New passwords do not match.";
    } else {

        $stmt = $conn->prepare(
            "SELECT password FROM patients WHERE id = ?"
        );
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();

        $patient = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($patient && password_verify($current_password, $patient["password"])) {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update = $conn->prepare(
                "UPDATE patients SET password = ? WHERE id = ?"
            );
            $update->bind_param("si", $hashed_password, $patient_id);

            if ($update->execute()) {
                $message = "Password changed successfully!";
            } else {
                $message = "Unable to change password.";
            }

            $update->close();

        } else {
            $message = "Current password is incorrect.";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password - CareBed</title>
</head>
<body>

<h2>Change Password</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Current Password:</label><br>
    <input type="password" name="current_password" required>
    <br><br>

    <label>New Password:</label><br>
    <input type="password" name="new_password"
           minlength="8" required>
    <br><br>

    <label>Confirm New Password:</label><br>
    <input type="password" name="confirm_password"
           minlength="8" required>
    <br><br>

    <button type="submit">Change Password</button>

</form>

<br>
<a href="profile.php">Back to Profile</a>

</body>
</html>

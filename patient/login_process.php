
<?php
session_start();
require_once("../config/database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT id, name, email, password FROM patients WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $patient = $result->fetch_assoc();

        if (password_verify($password, $patient["password"])) {

            $_SESSION["patient_id"] = $patient["id"];
            $_SESSION["patient_name"] = $patient["name"];

            header("Location: dashboard.php");
            exit;

        } else {
            echo "Invalid email or password.";
        }

    } else {
        echo "Invalid email or password.";
    }

    $stmt->close();

} else {
    header("Location: login.php");
    exit;
}
?>

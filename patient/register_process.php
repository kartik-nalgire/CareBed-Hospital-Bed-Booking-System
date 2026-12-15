
<?php
require_once("../config/database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $age = (int)($_POST["age"] ?? 0);
    $gender = $_POST["gender"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone === "" ||
        $age < 1 || $age > 120 ||
        !in_array($gender, ["Male", "Female", "Other"], true) ||
        strlen($password) < 8 ||
        $password !== $confirm_password
    ) {
        die("Invalid details or passwords do not match.");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare(
            "INSERT INTO patients (name, email, phone, age, gender, password)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssiss",
            $name,
            $email,
            $phone,
            $age,
            $gender,
            $hashed_password
        );

        $stmt->execute();

        echo "Registration successful!";

        $stmt->close();

    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            echo "This email is already registered.";
        } else {
            echo "Registration failed. Please try again.";
        }
    }

} else {
    header("Location: register.php");
    exit;
}
?>

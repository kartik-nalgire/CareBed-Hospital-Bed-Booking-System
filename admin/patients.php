
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once("../config/database.php");

$result = $conn->query(
    "SELECT id, name, email, phone, age, gender, created_at
     FROM patients
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Patients - CareBed Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h2>CareBed Admin</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="beds">
    <h2>All Registered Patients</h2>

    <div style="overflow-x:auto;">
        <table border="1" cellpadding="12"
               cellspacing="0"
               style="width:100%; background:white;">

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Registered On</th>
            </tr>

            <?php while ($patient = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo (int)$patient["id"]; ?></td>
                <td><?php echo htmlspecialchars($patient["name"]); ?></td>
                <td><?php echo htmlspecialchars($patient["email"]); ?></td>
                <td><?php echo htmlspecialchars($patient["phone"]); ?></td>
                <td><?php echo (int)$patient["age"]; ?></td>
                <td><?php echo htmlspecialchars($patient["gender"]); ?></td>
                <td><?php echo htmlspecialchars($patient["created_at"]); ?></td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>

</section>

</body>
</html>

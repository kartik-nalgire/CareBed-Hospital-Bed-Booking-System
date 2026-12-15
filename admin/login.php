
<?php
session_start();

if (isset($_SESSION["admin_id"])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - CareBed</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<section class="beds">
    <h2>Admin Login</h2>

    <form action="login_process.php" method="POST">

        <p>Email</p>
        <input type="email" name="email"
               placeholder="Enter admin email" required>

        <p>Password</p>
        <input type="password" name="password"
               placeholder="Enter password" required>

        <br><br>
        <button type="submit" class="btn">Login</button>

    </form>
</section>

</body>
</html>

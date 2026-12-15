
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login - CareBed</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h2>CareBed</h2>
    <a href="../index.php">Home</a>
</header>

<section class="beds">
    <h2>Patient Login</h2>

    <form action="login_process.php" method="POST">

        <p>Email</p>
        <input type="email" name="email"
               placeholder="Enter your email" required>

        <p>Password</p>
        <input type="password" name="password"
               placeholder="Enter your password" required>

        <br><br>
        <button type="submit" class="btn">Login</button>

    </form>

    <p>Don't have an account?
        <a href="register.php">Register here</a>
    </p>
</section>

</body>
</html>

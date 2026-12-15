
<?php
include("../config/database.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration - CareBed</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h2>CareBed</h2>
    <a href="../index.php">Home</a>
</header>

<section class="beds">
    <h2>Patient Registration</h2>

    <form action="register_process.php" method="POST">

        <p>Full Name</p>
        <input type="text" name="name" placeholder="Enter your name" required>

        <p>Email</p>
        <input type="email" name="email" placeholder="Enter your email" required>

        <p>Phone Number</p>
        <input type="tel" name="phone" placeholder="Enter phone number" required>

        <p>Password</p>
        <input type="password" name="password"
              placeholder="Create password"
              minlength="8" required>

        <p>Age</p>
        <input type="number" name="age" min="1" max="120" required>

        <p>Gender</p>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <p>Confirm Password</p>
     <input type="password" name="confirm_password"   
       placeholder="Confirm password"
       minlength="8" required>

        <br><br>
        <button type="submit" class="btn">Register</button>

    </form>
</section>

</body>
</html>

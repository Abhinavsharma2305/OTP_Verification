<?php
session_start();


if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>

    <!-- Link your CSS file -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="dashboard">
        <h1>Welcome!</h1>
        <p>You have successfully logged in with OTP.</p>

        <div class="user-info">
            <h2>Welcome to Dashboard</h2>
            <p>You are logged in as: <strong><?php echo htmlspecialchars($email); ?></strong></p>
      </div>
        //htmlspecialchars() converts dangerous HTML code into safe text so it cannot run in the browser.

        <form action="login.php" method="post">
            <button class="logout-btn" type="submit">login</button>
        </form>
    </div>

</body>
</html>

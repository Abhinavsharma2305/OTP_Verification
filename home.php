<?php
session_start();


if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: verify_login_otp_.php");
    exit();
}

$email = $_SESSION['email']; 
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome Page</title>

    <!-- Simple CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .welcome-box {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            width: 400px;
        }

        h1 {
            color: #00796b;
            margin-bottom: 20px;
        }

        p {
            font-size: 16px;
            margin-bottom: 20px;
            color: #333;
        }

        .btn {
            display: inline-block;
            background-color: #00796b;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            margin: 5px;
            cursor: pointer;
        }

        .btn-logout {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>

<div class="welcome-box">
    <h1>Welcome to My Website!</h1>
    <p>Hello, <strong><?php echo htmlspecialchars($email); ?></strong></p>
    <p>You have successfully logged in and verified your OTP.</p>

    <!-- Go to dashboard -->
    <a href="dashboard.php" class="btn">Go to Dashboard</a>

    <!-- Logout -->
    <form method="post" action="logout.php" style="display:inline;">
        <button type="submit" class="btn btn-logout">Logout</button>
    </form>
</div>

</body>
</html>

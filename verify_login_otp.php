<?php
session_start();
include('config.php'); //to about extra code of config file 

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit(); //aagar email bina dale sidha otp verify ke liye aage to hatao
}

$email = $_SESSION['email'];
$error = "";

if (isset($_POST['verify'])) {
    $otp = trim($_POST['otp']); //trim the spaces aagar typing ke time koi dal gaya ho to

   
   // stmt eak safe and sequre method hota hai database se baat karne ke liye and also to run the mysql query in safe way using user input
    $stmt = $conn->prepare("SELECT uid, name FROM user WHERE email=? AND otp=?");
    $stmt->bind_param("si", $email, $otp);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($uid, $name);
    $stmt->fetch();
    $stmt->close();

    if ($stmt->num_rows > 0 && $uid) {
        
        $_SESSION['uid'] = $uid;
        $_SESSION['name'] = $name;

        
        $stmt = $conn->prepare("UPDATE user SET otp=NULL WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->close();

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid OTP!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Login OTP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Verify Login OTP</h2>
    <?php if ($error != "") echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="submit" name="verify" class="btn">Verify</button>
    </form>
</div>
</body>
</html>

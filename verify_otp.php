<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (!isset($_SESSION['otp']) || !isset($_SESSION['email'])) {
    echo "No OTP session found. Please login/signup first.";
    exit();
}    //aagar user directly otp verify wala page khol rha hai to exit karwa do hacker hai.

// Check if form submitted
if (isset($_POST['verify'])) 
{
   
    $entered_otp = $_POST['otp'];

    // Compare with OTP stored in session
    if ($entered_otp == $_SESSION['otp']) {

        $_SESSION['logged_in'] = true;
        $email = $_SESSION['email'];

        
        unset($_SESSION['otp']);   //Very important security step
        //OTP should be used only once  //opt ko reuse nhi kar sake koi
// Simple:

//“Delete OTP after use.”

        // Redirect to HOME PAGE instead of dashboard
        header("Location: home.php");
        exit();
    } else {
        $error = "Incorrect OTP. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify OTP</title>

    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h2>Verify OTP</h2>
        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
        
        <form method="POST" action="">
            <input type="text" name="otp" placeholder="Enter OTP" required>
            <button type="submit" name="verify">Verify</button>
        </form>
    </div>

</body>
</html>

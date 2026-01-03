<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "otp_verification";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);


require __DIR__ . '/PHPMailer/src/Exception.php';  //exceptions or erros batane ke kaam aati hai
require __DIR__ . '/PHPMailer/src/PHPMailer.php';  //email create karta hai
require __DIR__ . '/PHPMailer/src/SMTP.php';  //ye mail ko dilevery karti hai.

use PHPMailer\PHPMailer\PHPMailer;  //“PHPMailer folder ke andar jo ‘PHPMailer’ class hai, use use karo.”
use PHPMailer\PHPMailer\Exception;  //“PHPMailer ki ‘Exception’ class ko bhi use karo.”

if (isset($_POST['login']))
{
    $email = $conn->real_escape_string($_POST['email']);  //sql ki injection prevention
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM user WHERE email='$email'");  //user database me hai ya nhi.
    if ($result->num_rows == 1) //ensure only eak hi user mila hai iss email poass ka.
    {
        $user = $result->fetch_assoc(); //fetch the detail of this user from asscoiate array
        if (password_verify($password, $user['password']))  //password ka verification ho rha hai
        {
            // Generate OTP
            $otp = rand(100000, 999999);
            $_SESSION['otp'] = $otp;
            $_SESSION['email'] = $email;

            // Send OTP via PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();  //gmail ke server ke through mail bhejega
                $mail->Host = 'smtp.gmail.com';  //Yahi se email jayega
                $mail->SMTPAuth = true;
                $mail->Username = 'abhinavsharma5583@gmail.com';       
                $mail->Password = 'kkgw gxbs ozmy rdoo';         
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('abhinavsharma5583@gmail.com', 'Login System');
                $mail->addAddress($email, $user['name']);

                $mail->isHTML(true);
                $mail->Subject = 'Your OTP for Login'; //display of mail par ye dikhega
                $mail->Body    = "Hello {$user['name']},<br>Your OTP code is <b>$otp</b>.";

                $mail->send();
                header("Location: verify_otp.php");
                exit();
            } catch (Exception $e) {
                echo "Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            echo "Incorrect password!";
        }
    } else {
        echo "Email not registered!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <!-- Link your CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    

    <div class="container">
        <h2>Login</h2>
        <form method="POST" action="">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        
    </div>

</body>
</html>
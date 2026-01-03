<?php
session_start();    //eak session start hoga jisme user ki detail store rahegi temperly jab tak browser close nhi ho jata 
ini_set('display_errors', 1);   //yaha se errors show honge display par
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);   //all the notice error show honge

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "otp_verification";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// aab yaha se php ki file lagegi 
 require __DIR__ . '/PHPMailer/src/Exception.php'; //require external file ko load karega DIR directory set akrega
  //Exception.php handles errors/exceptions for emails

// PHPMailer.php → main class that sends emails

// SMTP.php → handles SMTP (sending emails through Gmail/servers protocols)
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['signup'])) {
    $name = $conn->real_escape_string($_POST['name']);    //real_escape_string  / slash sign ke sath SQL injections hacking avoid krta hai
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    //encrypts kar dega  password ko
    //BCRYPT  algorithm used in encrypting this password

    // Check if email already exists
    $check = $conn->query("SELECT * FROM user WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo "Email already registered!";
    } else {
        $sql = "INSERT INTO user (name, email, password) VALUES ('$name', '$email', '$password')";
        if ($conn->query($sql) === TRUE) {
            // Generate OTP
            $otp = rand(100000, 999999);
            $_SESSION['otp'] = $otp;  //otp store in this session 
            $_SESSION['email'] = $email;

            
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();     //ohpmailer ko bolta hai isko use kaer mail ke server ke liye Simple Mail Transfer Protocol
                $mail->Host = 'smtp.gmail.com';   //konsa server use kar rhe ho
                $mail->SMTPAuth = true;    //SMTP Authentication using mail me login karke
                $mail->Username = 'abhinavsharma5583@gmail.com';       
                $mail->Password = 'kkgw gxbs ozmy rdoo';         
                $mail->SMTPSecure = 'tls';  //TLS = Transport Layer Security  such as encruption
                $mail->Port = 587;   //587 Port 587 for TLS

                $mail->setFrom('abhinavsharma5583@gmail.com', 'Signup System');  //inbox me name of sender signup system
                $mail->addAddress($email, $name);

                $mail->isHTML(true);   //html to the mail bold br etc
                $mail->Subject = 'Your OTP Code';   //subject of the email display par kya dikhega.
                $mail->Body    = "Hello $name,<br>Your OTP code is <b>$otp</b>.";

                $mail->send();

                
                header("Location: verify_otp.php");
                exit();

            } catch (Exception $e) {
                echo "Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            echo "Database Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Signup</title>

    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h2>Signup</h2>

        <!-- Signup Form -->
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="signup">Sign Up</button>
        </form>

        
    </div>

</body>
</html>



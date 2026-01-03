<?php //php ki startting
$host = "localhost"; //jo host use me le rhe hai jisse website and MYSQL eak hi machine par run kare
$user = "root"; //default username hota hai in xampp server
$password = "";  //by default empty password leta hai xampp server // empty for local development setup easy 
$dbname = "otp_verification";  //database me jo table ka naam diya hai jisse connect karke data retrivekarna hai

$conn = new mysqli($host, $user, $password, $dbname);  //eak naya connecy=tion banata hai databse ke sath taki table me data fetch ho sake 

if ($conn->connect_error) {   //aagar conncetion me koi error hai 
    die("Connection failed: " . $conn->connect_error);  //tyep conn failed or connection ka error batao
}
?>  //php ka end 

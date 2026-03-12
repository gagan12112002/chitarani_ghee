<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";
include "../config/mail.php";

$email = $_POST['email'];

$q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($q)==0){
    echo json_encode(["status"=>"error","message"=>"Email not found"]);
    exit;
}

$user = mysqli_fetch_assoc($q);

$otp = rand(100000,999999);

mysqli_query($conn,"
    UPDATE users 
    SET reset_otp='$otp'
    WHERE id='{$user['id']}'
");

$body = "
<h2>Password Reset OTP</h2>
<p>Your OTP is: <b>$otp</b></p>
<p>This OTP expires in 10 minutes.</p>
";

sendMail($email,"Password Reset OTP",$body);

echo json_encode(["status"=>"success","message"=>"OTP sent to email"]);

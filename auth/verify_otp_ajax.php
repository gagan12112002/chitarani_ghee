<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";

$email = $_SESSION['pending_email'] ?? '';
$otp = $_POST['otp'];

$q = mysqli_query($conn,"
SELECT * FROM users 
WHERE email='$email' 
AND otp='$otp'
AND otp_expiry > NOW()
");

if(mysqli_num_rows($q)>0){

    $user = mysqli_fetch_assoc($q);

    mysqli_query($conn,"
        UPDATE users 
        SET otp=NULL, otp_expiry=NULL
        WHERE id='{$user['id']}'
    ");

    $_SESSION['user_id']=$user['id'];
    $_SESSION['user_name']=$user['name'];
    $_SESSION['cart']=[];

    echo json_encode(["status"=>"success"]);
}else{
    echo json_encode(["status"=>"error","message"=>"Invalid OTP"]);
}

<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$check = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");
if(mysqli_num_rows($check)>0){
    echo json_encode([
        "status"=>"error",
        "message"=>"Email already exists"
    ]);
    exit;
}

mysqli_query($conn,"
INSERT INTO users (name,email,password)
VALUES ('$name','$email','$password')
");

echo json_encode([
    "status"=>"success",
    "message"=>"Registration successful"
]);

exit;
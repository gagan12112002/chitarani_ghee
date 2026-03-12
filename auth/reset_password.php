<?php
require_once __DIR__ . "/../config/error.php";

include "../config/db.php";

$token = $_GET['token'];

$q = mysqli_query($conn,"
SELECT * FROM users 
WHERE reset_token='$token'
AND reset_expiry > NOW()
");

if(mysqli_num_rows($q)==0){
    die("Invalid or expired link");
}

$user = mysqli_fetch_assoc($q);

if($_SERVER["REQUEST_METHOD"]=="POST"){

$new = password_hash($_POST['newpass'],PASSWORD_DEFAULT);

mysqli_query($conn,"
UPDATE users 
SET password='$new',
reset_token=NULL,
reset_expiry=NULL
WHERE id='{$user['id']}'
");

echo "Password Updated Successfully";
exit;
}
?>

<form method="POST">
<input type="password" name="newpass" required placeholder="New Password">
<button>Reset Password</button>
</form>

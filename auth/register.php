<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $q = mysqli_query($conn, "
        INSERT INTO users (name, email, password)
        VALUES ('$name', '$email', '$pass')
    ");

    if ($q) {
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['user_name'] = $name;

        $return = $_POST['return'] ?? '../index.php';
        header("Location: $return");
        exit;
    } else {
        $error = "Email already registered";
    }
}
?>

<h2>Create Account</h2>

<?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <input type="hidden" name="return" value="<?= $_GET['return'] ?? '../index.php' ?>">

<p id="registerError" style="color:red"></p>
    <button type="submit">Sign Up</button>
</form>

<p>
    Already have an account?
    <a href="login.php?return=<?= urlencode($_GET['return'] ?? '../index.php') ?>">
        Login
    </a>
</p>

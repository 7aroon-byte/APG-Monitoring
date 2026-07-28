<?php
session_start();
require 'db.php';

$message = "";

// Block access if OTP not verified
if (!isset($_SESSION['reset_user'])) {
    header("Location: forgot_password.html");
    exit;
}

$username = $_SESSION['reset_user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($password === '' || $confirm === '') {
        $message = "All fields are required";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "UPDATE users SET password = ? WHERE username = ?"
        );
        $stmt->bind_param("ss", $hash, $username);

        if ($stmt->execute()) {
            // Clear session after success
            unset($_SESSION['reset_user']);
            header("Location: login.php");
            exit;
        } else {
            $message = "Failed to update password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
    body{min-height:100vh;display:flex;justify-content:center;align-items:center;
    background:url('train-station.png') no-repeat center center fixed;
    background-size:cover;padding:20px}
    .login-box{background:white;padding:40px;border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,.3);max-width:400px;width:100%}
    h2{text-align:center;margin-bottom:30px}
    .input-box{margin-bottom:20px}
    input{width:100%;padding:12px;border:1px solid #ddd;border-radius:5px;font-size:16px}
    .login-btn{width:100%;padding:12px;background:#4a90e2;border:none;
    color:white;border-radius:5px;font-size:16px;cursor:pointer}
    .login-btn:hover{background:#3a7bc8}
    .error{color:red;text-align:center;margin-bottom:15px}
</style>
</head>

<body>

<div class="login-box">
    <h2>Reset Password</h2>

    <?php if ($message): ?>
        <div class="error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-box">
            <input type="password" name="password" placeholder="New Password" required>
        </div>

        <div class="input-box">
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        </div>

        <button class="login-btn" type="submit">Update Password</button>
    </form>
</div>

</body>
</html>

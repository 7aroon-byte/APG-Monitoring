<?php
session_start();
require 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = "Please enter username and password";
    } else {

        $stmt = $conn->prepare(
            "SELECT id, password, role FROM users WHERE username = ?"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $message = "Invalid username or password";
        } else {
            $user = $result->fetch_assoc();

            if (!password_verify($password, $user['password'])) {
                $message = "Invalid username or password";
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'engineer') {
                    header("Location: engineer_dashboard.php");
                } else {
                    header("Location: operator_dashboard.php");
                }
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Page</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{min-height:100vh;display:flex;justify-content:center;align-items:center;
background:url('train-station.png') no-repeat center center fixed;
background-size:cover;padding:20px}
.login-box{background:white;padding:40px;border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.3);width:100%;max-width:400px}
h2{text-align:center;margin-bottom:30px;color:#333}
.input-box{margin-bottom:20px}
.input-box input{width:100%;padding:12px;border:1px solid #ddd;
border-radius:5px;font-size:16px}
.input-box input:focus{outline:none;border-color:#4a90e2}
.options{display:flex;justify-content:space-between;
margin-bottom:25px;font-size:14px}
.remember{display:flex;align-items:center}
.remember input{margin-right:5px}
.forgot{color:#4a90e2;text-decoration:none}
.forgot:hover{text-decoration:underline}
.login-btn{width:100%;padding:12px;background:#4a90e2;color:white;
border:none;border-radius:5px;font-size:16px;cursor:pointer;margin-bottom:20px}
.login-btn:hover{background:#3a7bc8}
.register{text-align:center;font-size:14px}
.register a{color:#4a90e2;text-decoration:none}
.error{color:red;text-align:center;margin-bottom:15px}

/* ✅ Footer links */
.footer-links{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}
.footer-links a{
    color:#4a90e2;
    text-decoration:none;
    margin:0 8px;
}
.footer-links a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>Login</h2>

    <?php if ($message): ?>
        <div class="error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" id="loginForm">
        <div class="input-box">
            <input type="text" name="username" id="username" placeholder="Username" required>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="options">
            <div class="remember">
                <input type="checkbox" id="remember">
                <label for="remember">Remember me</label>
            </div>

            <a href="forgot_password.php" class="forgot">Forgot password?</a>
        </div>

        <button type="submit" class="login-btn">Login</button>
    </form>

    <div class="register">
        Don't have an account?
        <a href="register.php">Register me</a>
    </div>

    <!-- ✅ FAQ & Support links (PUBLIC) -->
    <div class="footer-links">
        <a href="faq.html">FAQ</a> |
        <a href="contact_support.php">Contact Support</a>
    </div>
</div>

<script>
const usernameInput = document.getElementById('username');
const remember = document.getElementById('remember');

window.addEventListener('load', () => {
    const savedUser = localStorage.getItem('username');
    if (savedUser) {
        usernameInput.value = savedUser;
        remember.checked = true;
    }
});

document.getElementById('loginForm').addEventListener('submit', () => {
    if (remember.checked) {
        localStorage.setItem('username', usernameInput.value);
    } else {
        localStorage.removeItem('username');
    }
});
</script>

</body>
</html>

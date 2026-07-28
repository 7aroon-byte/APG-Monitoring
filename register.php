<?php
require 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $role     = $_POST['role'] ?? '';

    // 1️⃣ Basic validation
    if ($username === '' || $email === '' || $password === '' || $confirm === '' || $role === '') {
        $message = "All fields are required";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match";
    } elseif (!in_array($role, ['engineer', 'operator'])) {
        $message = "Invalid role selected";
    } else {

        // 2️⃣ Check duplicate username or email
        $check = $conn->prepare(
            "SELECT id FROM users WHERE username = ? OR email = ?"
        );
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Username or Email already exists";
        } else {

            // 3️⃣ Hash password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // 4️⃣ Insert user with role
            $stmt = $conn->prepare(
                "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssss", $username, $email, $hash, $role);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $message = "Registration failed";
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
    <title>Register</title>

    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
        body{min-height:100vh;display:flex;justify-content:center;align-items:center;
        background:url('train-station.png') no-repeat center center fixed;
        background-size:cover;padding:20px}
        .login-box{background:white;padding:40px;border-radius:10px;
        box-shadow:0 5px 20px rgba(0,0,0,.3);width:100%;max-width:400px}
        h2{text-align:center;margin-bottom:30px;color:#333}
        .input-box{margin-bottom:20px}
        .input-box input,
        .input-box select{
            width:100%;
            padding:12px;
            border:1px solid #ddd;
            border-radius:5px;
            font-size:16px
        }
        .input-box input:focus,
        .input-box select:focus{
            outline:none;
            border-color:#4a90e2
        }
        .login-btn{width:100%;padding:12px;background:#4a90e2;color:white;
        border:none;border-radius:5px;font-size:16px;cursor:pointer;margin-bottom:20px}
        .login-btn:hover{background:#3a7bc8}
        .register{text-align:center;font-size:14px}
        .register a{color:#4a90e2;text-decoration:none}
        .error{color:red;text-align:center;margin-bottom:15px}
    </style>
</head>

<body>

<div class="login-box">
    <h2>Register</h2>

    <?php if ($message): ?>
        <div class="error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-box">
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-box">
            <input type="email" name="email" placeholder="Gmail Address" required>
        </div>

        <div class="input-box">
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="engineer">Engineer</option>
                <option value="operator">Operator</option>
            </select>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="input-box">
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        </div>

        <button type="submit" class="login-btn">Register</button>
    </form>

    <div class="register">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>

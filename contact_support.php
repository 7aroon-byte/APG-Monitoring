<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $role       = $_POST['role'] ?? '';
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $issue_type = $_POST['issue_type'] ?? '';
    $message    = trim($_POST['message'] ?? '');

    if ($role === '' || $name === '' || $email === '' || $issue_type === '' || $message === '') {
        header("Location: contact_support.php?error=1");
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO support_tickets (requester_role, name, email, issue_type, message)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssss", $role, $name, $email, $issue_type, $message);

    if ($stmt->execute()) {
        header("Location: contact_support.php?success=1");
        exit;
    } else {
        header("Location: contact_support.php?error=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact System Support</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:url('train-station.png') no-repeat center center fixed;
    background-size:cover;
    padding:20px;
}
.support-box{
    background:white;
    width:100%;
    max-width:600px;
    padding:40px;
    border-radius:12px;
    box-shadow:0 6px 20px rgba(0,0,0,0.3);
}
.support-box h2{
    text-align:center;
    margin-bottom:15px;
    color:#333;
}
.support-box p{
    text-align:center;
    font-size:14px;
    color:#555;
    margin-bottom:25px;
}
input, select, textarea, button{
    width:100%;
    padding:12px;
    margin-bottom:16px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:14px;
}
textarea{
    min-height:120px;
    resize:vertical;
}
button{
    background:#4a90e2;
    color:white;
    border:none;
    cursor:pointer;
    font-size:15px;
}
button:hover{background:#3a7bc8}
.alert{
    text-align:center;
    margin-bottom:20px;
    font-size:14px;
    color:#d9534f;
}
.alert.success{color:green}
.back{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}
.back a{
    color:#4a90e2;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="support-box">
    <h2>Contact System Support</h2>
    <p>
        This form is used to request assistance from the system administrator
        if you are unable to access the APG Monitoring System.
    </p>

    <!-- SUCCESS / ERROR MESSAGE -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert success">
             Your request has been sent to the system administrator.
        </div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert">
             Failed to submit support request. Please try again.
        </div>
    <?php endif; ?>

    <!--  FORM (hidden after success) -->
    <?php if (!isset($_GET['success'])): ?>
    <form method="POST">

        <select name="role" required>
            <option value="">Select Your Role</option>
            <option value="operator">Operator</option>
            <option value="engineer">Engineer</option>
        </select>

        <input type="text" name="name" placeholder="Your Full Name" required>

        <input type="email" name="email" placeholder="Your Email Address" required>

        <select name="issue_type" required>
            <option value="">Select Issue Type</option>
            <option value="login_issue">Login Issue</option>
            <option value="account_locked">Account Locked</option>
            <option value="password_reset">Password Reset Request</option>
            <option value="other">Other</option>
        </select>

        <textarea name="message" placeholder="Describe your issue in detail..." required></textarea>

        <button type="submit">Submit Support Request</button>
    </form>
    <?php endif; ?>

    <div class="back">
        <a href="login.php">⬅ Back to Login</a>
    </div>
</div>

</body>
</html>

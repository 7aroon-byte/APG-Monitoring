<?php
require 'db.php';
require 'mailer.php';

date_default_timezone_set('Asia/Kuala_Lumpur');

$username = $_POST['username'] ?? '';

if ($username === '') {
    exit("Username required");
}

// 🔁 CHANGE: verify email by USERNAME (not staff_id)
$stmt = $conn->prepare("SELECT email FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    exit("Invalid Username");
}

$email = $result->fetch_assoc()['email'];

// OTP generation (UNCHANGED)
$otp = random_int(100000, 999999);
$otpHash = password_hash($otp, PASSWORD_DEFAULT);
$expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

// Store OTP
$update = $conn->prepare(
    "UPDATE users SET otp=?, otp_expiry=?, otp_attempts=0 WHERE username=?"
);
$update->bind_param("sss", $otpHash, $expiry, $username);
$update->execute();

// 🔐 Send OTP using YOUR working mailer
if (sendOTP($email, $otp)) {
    echo "OTP sent";
} else {
    echo "Failed to send OTP";
}

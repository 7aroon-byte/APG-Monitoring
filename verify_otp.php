<?php
session_start();
require 'db.php';

date_default_timezone_set('Asia/Kuala_Lumpur');

$username = $_POST['username'] ?? '';
$otp      = $_POST['otp'] ?? '';

if ($username === '' || $otp === '') {
    echo "Invalid request";
    exit;
}

// 1️⃣ Fetch OTP data
$stmt = $conn->prepare(
    "SELECT otp, otp_expiry, otp_attempts FROM users WHERE username = ?"
);

if (!$stmt) {
    echo "SQL prepare failed (SELECT)";
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "User not found";
    exit;
}

$row = $result->fetch_assoc();

// 2️⃣ Check attempts
if ($row['otp_attempts'] >= 5) {
    echo "Too many attempts. Request new OTP.";
    exit;
}

// 3️⃣ Check expiry
if ($row['otp_expiry'] === null || strtotime($row['otp_expiry']) < time()) {
    echo "OTP expired";
    exit;
}

// 4️⃣ Verify OTP
if (!password_verify($otp, $row['otp'])) {

    $inc = $conn->prepare(
        "UPDATE users SET otp_attempts = otp_attempts + 1 WHERE username = ?"
    );

    if (!$inc) {
        echo "SQL prepare failed (UPDATE attempts)";
        exit;
    }

    $inc->bind_param("s", $username);
    $inc->execute();

    echo "Invalid OTP";
    exit;
}

// 5️⃣ OTP correct → clear OTP
$clear = $conn->prepare(
    "UPDATE users SET otp=NULL, otp_expiry=NULL, otp_attempts=0 WHERE username = ?"
);

if (!$clear) {
    echo "SQL prepare failed (CLEAR OTP)";
    exit;
}

$clear->bind_param("s", $username);
$clear->execute();

// ✅ ONLY NOW set session
$_SESSION['reset_user'] = $username;

echo "OTP verified";
exit;

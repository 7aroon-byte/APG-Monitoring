<?php
session_start();
require 'db.php';

// 🔐 Operator only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'operator') {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT id, username, email, role, profile_picture, created_at
     FROM users WHERE id = ?"
);
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    echo "User not found";
    exit;
}

$profilePic = $user['profile_picture']
    ? 'uploads/profile_pictures/'.$user['profile_picture']
    : 'uploads/profile_pictures/default.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6f8;min-height:100vh}
.header{
    background:#2c7be5;
    color:white;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
}
.container{
    padding:40px;
    display:flex;
    justify-content:center;
}
.profile-box{
    background:white;
    width:100%;
    max-width:700px;
    padding:40px;
    border-radius:12px;
    box-shadow:0 6px 16px rgba(0,0,0,0.12);
}
.profile-pic{
    text-align:center;
    margin-bottom:25px;
}
.profile-pic img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #2c7be5;
}
.field{margin-bottom:20px}
label{font-size:13px;color:#777}
p{font-size:18px;font-weight:bold;color:#333;margin-top:5px}
button{
    width:100%;
    padding:12px;
    background:#2c7be5;
    border:none;
    color:white;
    font-size:15px;
    cursor:pointer;
}
button:hover{background:#1f5fc4}
</style>
</head>

<body>

<div class="header">
    <h2>My Profile</h2>
    <a href="operator_dashboard.php" style="color:white">⬅ Back</a>
</div>

<div class="container">
<div class="profile-box">

<div class="profile-pic">
    <img src="<?= htmlspecialchars($profilePic) ?>">
</div>

<div class="field">
    <label>User ID</label>
    <p><?= htmlspecialchars($user['id']) ?></p>
</div>

<div class="field">
    <label>Username</label>
    <p><?= htmlspecialchars($user['username']) ?></p>
</div>

<div class="field">
    <label>Email</label>
    <p><?= htmlspecialchars($user['email']) ?></p>
</div>

<div class="field">
    <label>Role</label>
    <p><?= htmlspecialchars($user['role']) ?></p>
</div>

<div class="field">
    <label>Account Created</label>
    <p><?= htmlspecialchars($user['created_at']) ?></p>
</div>

<form action="operator_profile_edit.php" method="GET">
    <button>Edit Profile</button>
</form>

</div>
</div>

</body>
</html>


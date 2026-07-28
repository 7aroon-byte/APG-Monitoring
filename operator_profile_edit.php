<?php
session_start();
require 'db.php';

// 🔐 Operator only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'operator') {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $picName  = null;

    if (!empty($_FILES['profile_picture']['name'])) {
        $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $picName = 'user_'.$userId.'_'.time().'.'.$ext;
        move_uploaded_file(
            $_FILES['profile_picture']['tmp_name'],
            'uploads/profile_pictures/'.$picName
        );
    }

    if ($picName) {
        $stmt = $conn->prepare(
            "UPDATE users SET username=?, email=?, profile_picture=? WHERE id=?"
        );
        $stmt->bind_param("sssi", $username, $email, $picName, $userId);
    } else {
        $stmt = $conn->prepare(
            "UPDATE users SET username=?, email=? WHERE id=?"
        );
        $stmt->bind_param("ssi", $username, $email, $userId);
    }

    if ($stmt->execute()) {
        $_SESSION['username'] = $username;
        header("Location: operator_profile.php");
        exit;
    } else {
        $message = "Update failed";
    }
}

$stmt = $conn->prepare(
    "SELECT username, email FROM users WHERE id=?"
);
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6f8;min-height:100vh}
.container{
    padding:40px;
    display:flex;
    justify-content:center;
}
.box{
    background:white;
    width:100%;
    max-width:600px;
    padding:40px;
    border-radius:12px;
}
input,button{
    width:100%;
    padding:12px;
    margin-bottom:15px;
}
button{
    background:#2c7be5;
    color:white;
    border:none;
    cursor:pointer;
}
.password{
    background:#dc3545;
}
</style>
</head>

<body>

<div class="container">
<div class="box">

<h2>Edit Profile</h2>

<?php if ($message): ?>
<p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="username"
           value="<?= htmlspecialchars($user['username']) ?>" required>

    <input type="email" name="email"
           value="<?= htmlspecialchars($user['email']) ?>" required>

    <input type="file" name="profile_picture" accept="image/*">

    <button type="submit">Save Changes</button>
</form>

<hr>

<a href="forgot_password.php?username=<?= urlencode($user['username']) ?>">
    <button type="button" class="password">
        Change Password (OTP Verification)
    </button>
</a>

</div>
</div>

</body>
</html>

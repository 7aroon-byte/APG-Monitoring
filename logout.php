<?php
session_start();

// If user confirmed logout
if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {

    // Unset all session variables
    $_SESSION = [];

    // Destroy the session
    session_destroy();

    // Delete session cookie (extra security)
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    // Redirect to login
    header("Location: login.php");
    exit;
}

// Cancel logout → redirect back based on role
if (isset($_POST['confirm']) && $_POST['confirm'] === 'no') {
    if ($_SESSION['role'] === 'engineer') {
        header("Location: engineer_dashboard.php");
    } else {
        header("Location: operator_dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Logout</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
        linear-gradient(
            rgba(0,0,0,0.4),
            rgba(0,0,0,0.4)
        ),
        url('train-station.png') no-repeat center center fixed;
    background-size:cover;
}
.confirm-box{
    background:white;
    padding:40px;
    width:100%;
    max-width:420px;
    border-radius:12px;
    box-shadow:0 6px 20px rgba(0,0,0,0.3);
    text-align:center;
}
.confirm-box h2{
    margin-bottom:15px;
    color:#333;
}
.confirm-box p{
    font-size:14px;
    color:#555;
    margin-bottom:25px;
}
.buttons{
    display:flex;
    justify-content:space-between;
    gap:15px;
}
button{
    flex:1;
    padding:12px;
    font-size:15px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.logout{
    background:#dc3545;
    color:white;
}
.logout:hover{background:#c82333}
.cancel{
    background:#6c757d;
    color:white;
}
.cancel:hover{background:#5a6268}
</style>
</head>

<body>

<div class="confirm-box">
    <h2>Confirm Logout</h2>
    <p>Are you sure you want to log out from the system?</p>

    <form method="POST">
        <div class="buttons">
            <button type="submit" name="confirm" value="yes" class="logout">
                Yes, Logout
            </button>
            <button type="submit" name="confirm" value="no" class="cancel">
                Cancel
            </button>
        </div>
    </form>
</div>

</body>
</html>


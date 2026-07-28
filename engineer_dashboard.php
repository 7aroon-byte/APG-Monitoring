<?php
session_start();
require 'db.php';

// 🔐 Access control: Engineer only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'engineer') {
    header("Location: login.php");
    exit;
}

// Fetch some basic stats (optional but good for dashboard)
$totalGates = $conn->query("SELECT COUNT(*) AS total FROM gates")->fetch_assoc()['total'] ?? 0;
$totalFaults = $conn->query("SELECT COUNT(*) AS total FROM fault_reports WHERE status != 'resolved'")->fetch_assoc()['total'] ?? 0;
$totalMaintenance = $conn->query("SELECT COUNT(*) AS total FROM maintenance_logs")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Engineer Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{
    min-height:100vh;
    background:#f4f6f8;
}
.header{
    background:#4a90e2;
    color:white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.header h2{font-size:22px}
.header a{
    color:white;
    text-decoration:none;
    font-size:14px;
    margin-left:15px;
}
.container{
    padding:30px;
}
.welcome{
    margin-bottom:25px;
}
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}
body{
    min-height:100vh;
    background:
        linear-gradient(
            rgba(244,246,248,0.92),
            rgba(244,246,248,0.92)
        ),
        url('image-2.png') no-repeat center center fixed;
    background-size:cover;
}

.card h3{
    font-size:16px;
    color:#555;
    margin-bottom:10px;
}
.card p{
    font-size:28px;
    font-weight:bold;
    color:#4a90e2;
}
.menu{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}
.menu a{
    display:block;
    background:white;
    padding:18px;
    border-radius:8px;
    text-decoration:none;
    color:#333;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    transition:0.2s;
}
.menu a:hover{
    transform:translateY(-3px);
    box-shadow:0 6px 16px rgba(0,0,0,0.15);
}
.menu a h4{
    margin-bottom:8px;
    color:#4a90e2;
}
.menu a p{
    font-size:14px;
    color:#555;
}
.footer{
    text-align:center;
    padding:15px;
    font-size:13px;
    color:#777;
}
</style>
</head>

<body>

<div class="header">
    <h2>Engineer Dashboard</h2>
    <div>
        Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="welcome">
        <h3>System Overview</h3>
        <p>Automatic Platform Gate (APG) Monitoring & Maintenance System</p>
    </div>

    <!-- 🔢 Summary Cards -->
    <div class="cards">
        <div class="card">
            <h3>Total APG Gates</h3>
            <p><?= $totalGates ?></p>
        </div>
        <div class="card">
            <h3>Active Faults</h3>
            <p><?= $totalFaults ?></p>
        </div>
        <div class="card">
            <h3>Maintenance Records</h3>
            <p><?= $totalMaintenance ?></p>
        </div>
    </div>

    <!-- 📂 Engineer Actions -->
    <div class="menu">
        <a href="maintenance_logs.php">
            <h4>Maintenance Logs</h4>
            <p>Create, update, and review APG maintenance records.</p>
        </a>

        <a href="fault_reports.php">
            <h4>Fault Management</h4>
            <p>View and resolve reported gate faults.</p>
        </a>

        <a href="incident_reports.php">
            <h4>Incident Analysis</h4>
            <p>Analyze passenger incidents and emergency events.</p>
        </a>

        <a href="audit_logs.php">
            <h4>Audit Logs</h4>
            <p>Review system activity and security logs.</p>
        </a>

        <a href="engineer_profile.php">
            <h4>My Profile</h4>
            <p>View your account and role information.</p>
        </a>
    </div>

</div>

<div class="footer">
    © <?= date('Y') ?> APG Cybersecurity Monitoring System | Engineer Access
</div>

</body>
</html>

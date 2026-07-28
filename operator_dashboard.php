<?php
session_start();
require 'db.php';

// 🔐 Access control: Operator only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'operator') {
    header("Location: login.php");
    exit;
}

// Fetch overview data (read-only for operator)
$totalGates = $conn->query("SELECT COUNT(*) AS total FROM gates")->fetch_assoc()['total'] ?? 0;
$activeFaults = $conn->query(
    "SELECT COUNT(*) AS total FROM fault_reports WHERE status != 'resolved'"
)->fetch_assoc()['total'] ?? 0;
$totalIncidents = $conn->query(
    "SELECT COUNT(*) AS total FROM incident_reports"
)->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Operator Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{
    min-height:100vh;
    background:
        linear-gradient(
            rgba(244,246,248,0.92),
            rgba(244,246,248,0.92)
        ),
        url('train-station.png') no-repeat center center fixed;
    background-size:cover;
}

.header{
    background:#2c7be5;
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
.card{
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
.card h3{
    font-size:16px;
    color:#555;
    margin-bottom:10px;
}
.card p{
    font-size:28px;
    font-weight:bold;
    color:#2c7be5;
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
    color:#2c7be5;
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
    <h2>Operator Dashboard</h2>
    <div>
        Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="welcome">
        <h3>Operational Overview</h3>
        <p>Automatic Platform Gate (APG) Monitoring System</p>
    </div>

    <!-- 🔢 Summary Cards -->
    <div class="cards">
        <div class="card">
            <h3>Total APG Gates</h3>
            <p><?= $totalGates ?></p>
        </div>
        <div class="card">
            <h3>Active Faults</h3>
            <p><?= $activeFaults ?></p>
        </div>
        <div class="card">
            <h3>Incident Reports</h3>
            <p><?= $totalIncidents ?></p>
        </div>
    </div>

    <!-- 📂 Operator Actions -->
    <div class="menu">

        <a href="fault_reports.php">
            <h4>Report a Fault</h4>
            <p>Submit and track gate fault reports.</p>
        </a>

        <a href="incident_reports.php">
            <h4>Log Incident</h4>
            <p>Record passenger incidents and emergencies.</p>
        </a>

        <a href="gate_status.php">
            <h4>Gate Status</h4>
            <p>View current operational status of APG gates.</p>
        </a>

        <a href="operator_profile.php">
            <h4>My Profile</h4>
            <p>View your account and role information.</p>
        </a>

    </div>

</div>

<div class="footer">
    © <?= date('Y') ?> APG Cybersecurity Monitoring System | Operator Access
</div>

</body>
</html>

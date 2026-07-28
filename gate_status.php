<?php
session_start();
require 'db.php';

// 🔐 Operator only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'operator') {
    header("Location: login.php");
    exit;
}

// Fetch all gates
$result = $conn->query(
    "SELECT gate_code, location, status
     FROM gates
     ORDER BY gate_code ASC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Gate Status</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6f8;min-height:100vh}
.header{
    background:#2c7be5;
    color:white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.header a{
    color:white;
    text-decoration:none;
    font-size:14px;
}
.container{
    padding:30px;
}
h3{margin-bottom:20px}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
th, td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:left;
}
th{
    background:#f0f0f0;
}
.status{
    font-weight:bold;
    text-transform:capitalize;
}
.status.operational{color:green}
.status.fault{color:red}
.status.maintenance{color:#f39c12}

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
    <h2>Gate Status</h2>
    <a href="operator_dashboard.php">⬅ Back to Dashboard</a>
</div>

<div class="container">

    <h3>Automatic Platform Gate Status</h3>

    <table>
        <tr>
            <th>Gate Code</th>
            <th>Location</th>
            <th>Status</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($gate = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($gate['gate_code']) ?></td>
                <td><?= htmlspecialchars($gate['location']) ?></td>
                <td class="status <?= htmlspecialchars($gate['status']) ?>">
                    <?= htmlspecialchars($gate['status']) ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="3">No gates found</td>
            </tr>
        <?php endif; ?>
    </table>

</div>

<div class="footer">
    © <?= date('Y') ?> APG Cybersecurity Monitoring System | Operator Access
</div>

</body>
</html>

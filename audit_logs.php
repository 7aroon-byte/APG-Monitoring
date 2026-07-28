<?php
session_start();
require 'db.php';

// 🔐 Engineer only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'engineer') {
    header("Location: login.php");
    exit;
}

// Fetch audit logs (latest first)
$result = $conn->query(
    "SELECT id, username, role, action, created_at
     FROM audit_logs
     ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Audit Logs</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6f8;min-height:100vh}
.header{
    background:#4a90e2;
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
    font-size:14px;
}
th{
    background:#f0f0f0;
}
.role-badge{
    display:inline-block;
    padding:4px 10px;
    border-radius:12px;
    font-size:12px;
    color:white;
}
.role-engineer{background:#4a90e2}
.role-operator{background:#2c7be5}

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
    <h2>Audit Logs</h2>
    <a href="engineer_dashboard.php">⬅ Back to Dashboard</a>
</div>

<div class="container">

    <h3>System Activity Logs</h3>

    <table>
        <tr>
            <th>#</th>
            <th>User</th>
            <th>Role</th>
            <th>Action</th>
            <th>Date & Time</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($log = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $log['id'] ?></td>
                <td><?= htmlspecialchars($log['username']) ?></td>
                <td>
                    <span class="role-badge role-<?= htmlspecialchars($log['role']) ?>">
                        <?= htmlspecialchars($log['role']) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($log['action']) ?></td>
                <td><?= htmlspecialchars($log['created_at']) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No audit records found</td>
            </tr>
        <?php endif; ?>
    </table>

</div>

<div class="footer">
    © <?= date('Y') ?> APG Cybersecurity Monitoring System | Engineer Audit Access
</div>

</body>
</html>

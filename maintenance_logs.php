<?php
session_start();
require 'db.php';

// 🔐 Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$role   = $_SESSION['role'];
$message = "";

/* ===============================
   ENGINEER: Create maintenance log
================================ */
if ($role === 'engineer' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_log'])) {
    $gate_id   = $_POST['gate_id'] ?? '';
    $task_type = trim($_POST['task_type'] ?? '');
    $notes     = trim($_POST['notes'] ?? '');

    if ($gate_id === '' || $task_type === '') {
        $message = "Gate and task type are required";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO maintenance_logs (gate_id, engineer_id, task_type, notes)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("iiss", $gate_id, $userId, $task_type, $notes);

        if ($stmt->execute()) {
            $message = "Maintenance log created successfully";
        } else {
            $message = "Failed to create maintenance log";
        }
    }
}

/* ===============================
   ENGINEER: Update maintenance status
================================ */
if ($role === 'engineer' && isset($_POST['log_id'], $_POST['status'])) {
    $log_id = $_POST['log_id'];
    $status = $_POST['status'];

    if (in_array($status, ['pending', 'in_progress', 'completed'])) {
        $stmt = $conn->prepare(
            "UPDATE maintenance_logs
             SET status = ?
             WHERE id = ?"
        );
        $stmt->bind_param("si", $status, $log_id);
        $stmt->execute();
    }
}

/* ===============================
   FETCH DATA
================================ */

// Gates for dropdown
$gates = $conn->query("SELECT id, gate_code FROM gates");

// Maintenance logs
$logs = $conn->query(
    "SELECT m.*, g.gate_code, u.username AS engineer_name
     FROM maintenance_logs m
     JOIN gates g ON m.gate_id = g.id
     JOIN users u ON m.engineer_id = u.id
     ORDER BY m.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Maintenance Logs</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6f8;min-height:100vh}
.header{
    background:#4a90e2;color:white;padding:15px 30px;
    display:flex;justify-content:space-between;align-items:center
}
.container{padding:30px}
h2,h3{margin-bottom:15px}
.message{margin-bottom:15px;color:#2c7be5}
form{background:white;padding:20px;border-radius:8px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);margin-bottom:30px}
input, select, textarea, button{
    width:100%;padding:10px;margin-bottom:15px;
    border:1px solid #ccc;border-radius:5px;font-size:14px
}
button{background:#4a90e2;color:white;border:none;cursor:pointer}
button:hover{background:#3a7bc8}
table{
    width:100%;border-collapse:collapse;background:white;
    box-shadow:0 4px 10px rgba(0,0,0,0.1)
}
th, td{padding:12px;border-bottom:1px solid #ddd;text-align:left}
th{background:#f0f0f0}
.status{font-weight:bold}
</style>
</head>

<body>

<div class="header">
    <h2>Maintenance Logs</h2>
    <a href="<?= $role === 'engineer' ? 'engineer_dashboard.php' : 'operator_dashboard.php' ?>"
       style="color:white;text-decoration:none">Back to Dashboard</a>
</div>

<div class="container">

<?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<!-- ===============================
     ENGINEER CREATE FORM
=============================== -->
<?php if ($role === 'engineer'): ?>
<form method="POST">
    <h3>Create Maintenance Log</h3>

    <select name="gate_id" required>
        <option value="">Select Gate</option>
        <?php while ($g = $gates->fetch_assoc()): ?>
            <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['gate_code']) ?></option>
        <?php endwhile; ?>
    </select>

    <input type="text" name="task_type" placeholder="Task Type (Inspection, Repair, Calibration)" required>

    <textarea name="notes" placeholder="Maintenance notes (optional)"></textarea>

    <button type="submit" name="create_log">Create Log</button>
</form>
<?php endif; ?>

<!-- ===============================
     MAINTENANCE LOG LIST
=============================== -->
<h3>Maintenance History</h3>

<table>
<tr>
    <th>Gate</th>
    <th>Engineer</th>
    <th>Task</th>
    <th>Notes</th>
    <th>Status</th>
    <th>Date</th>
    <?php if ($role === 'engineer'): ?><th>Action</th><?php endif; ?>
</tr>

<?php while ($m = $logs->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($m['gate_code']) ?></td>
    <td><?= htmlspecialchars($m['engineer_name']) ?></td>
    <td><?= htmlspecialchars($m['task_type']) ?></td>
    <td><?= htmlspecialchars($m['notes']) ?></td>
    <td class="status"><?= htmlspecialchars($m['status']) ?></td>
    <td><?= htmlspecialchars($m['created_at']) ?></td>

    <?php if ($role === 'engineer'): ?>
    <td>
        <?php if ($m['status'] !== 'completed'): ?>
        <form method="POST" style="margin:0">
            <input type="hidden" name="log_id" value="<?= $m['id'] ?>">
            <select name="status">
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
            </select>
            <button type="submit">Update</button>
        </form>
        <?php else: ?>
            ✔ Completed
        <?php endif; ?>
    </td>
    <?php endif; ?>
</tr>
<?php endwhile; ?>
</table>

</div>

</body>
</html>

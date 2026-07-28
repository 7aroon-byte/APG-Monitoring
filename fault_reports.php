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
   OPERATOR: Submit fault report
================================ */
if ($role === 'operator' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $gate_id     = $_POST['gate_id'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if ($gate_id === '' || $description === '') {
        $message = "All fields are required";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO fault_reports (gate_id, operator_id, description)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iis", $gate_id, $userId, $description);

        if ($stmt->execute()) {
            $message = "Fault reported successfully";
        } else {
            $message = "Failed to submit fault";
        }
    }
}

/* ===============================
   ENGINEER: Update fault status
================================ */
if ($role === 'engineer' && isset($_POST['fault_id'], $_POST['status'])) {
    $fault_id = $_POST['fault_id'];
    $status   = $_POST['status'];

    if (in_array($status, ['assigned', 'resolved'])) {
        $stmt = $conn->prepare(
            "UPDATE fault_reports
             SET status = ?, assigned_engineer_id = ?
             WHERE id = ?"
        );
        $stmt->bind_param("sii", $status, $userId, $fault_id);
        $stmt->execute();
    }
}

/* ===============================
   FETCH DATA
================================ */

// Gates for operator dropdown
$gates = $conn->query("SELECT id, gate_code FROM gates");

// Fault list
if ($role === 'operator') {
    $faults = $conn->prepare(
        "SELECT f.*, g.gate_code
         FROM fault_reports f
         JOIN gates g ON f.gate_id = g.id
         WHERE f.operator_id = ?
         ORDER BY f.created_at DESC"
    );
    $faults->bind_param("i", $userId);
    $faults->execute();
    $faultList = $faults->get_result();
} else {
    $faultList = $conn->query(
        "SELECT f.*, g.gate_code, u.username AS operator_name
         FROM fault_reports f
         JOIN gates g ON f.gate_id = g.id
         JOIN users u ON f.operator_id = u.id
         ORDER BY f.created_at DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Fault Reports</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6f8;min-height:100vh}
.header{
    background:#4a90e2;color:white;padding:15px 30px;
    display:flex;justify-content:space-between;align-items:center
}
.container{padding:30px}
h2{margin-bottom:20px}
.message{margin-bottom:15px;color:#d9534f}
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
    <h2>Fault Reports</h2>
    <a href="<?= $role === 'engineer' ? 'engineer_dashboard.php' : 'operator_dashboard.php' ?>"
       style="color:white;text-decoration:none">Back to Dashboard</a>
</div>

<div class="container">

<?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<!-- ===============================
     OPERATOR FORM
=============================== -->
<?php if ($role === 'operator'): ?>
<form method="POST">
    <h3>Report New Fault</h3>

    <select name="gate_id" required>
        <option value="">Select Gate</option>
        <?php while ($g = $gates->fetch_assoc()): ?>
            <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['gate_code']) ?></option>
        <?php endwhile; ?>
    </select>

    <textarea name="description" placeholder="Describe the fault..." required></textarea>

    <button type="submit">Submit Fault</button>
</form>
<?php endif; ?>

<!-- ===============================
     FAULT LIST
=============================== -->
<h3>Fault History</h3>

<table>
<tr>
    <th>Gate</th>
    <?php if ($role === 'engineer'): ?><th>Reported By</th><?php endif; ?>
    <th>Description</th>
    <th>Status</th>
    <?php if ($role === 'engineer'): ?><th>Action</th><?php endif; ?>
</tr>

<?php while ($f = $faultList->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($f['gate_code']) ?></td>
    <?php if ($role === 'engineer'): ?>
        <td><?= htmlspecialchars($f['operator_name']) ?></td>
    <?php endif; ?>
    <td><?= htmlspecialchars($f['description']) ?></td>
    <td class="status"><?= htmlspecialchars($f['status']) ?></td>

    <?php if ($role === 'engineer'): ?>
    <td>
        <?php if ($f['status'] !== 'resolved'): ?>
        <form method="POST" style="margin:0">
            <input type="hidden" name="fault_id" value="<?= $f['id'] ?>">
            <select name="status">
                <option value="assigned">Assign</option>
                <option value="resolved">Resolve</option>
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

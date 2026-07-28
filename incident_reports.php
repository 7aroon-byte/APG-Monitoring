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
   OPERATOR: Submit incident
================================ */
if ($role === 'operator' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_incident'])) {

    $gate_id       = $_POST['gate_id'] ?? '';
    $incident_type = $_POST['incident_type'] ?? '';
    $description   = trim($_POST['description'] ?? '');

    if ($gate_id === '' || $incident_type === '' || $description === '') {
        $message = "All fields are required";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO incident_reports (gate_id, operator_id, incident_type, description)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("iiss", $gate_id, $userId, $incident_type, $description);

        if ($stmt->execute()) {
            // ✅ Force reload so history updates
            header("Location: incident_reports.php");
            exit;
        } else {
            $message = "Failed to submit incident";
        }
    }
}

/* ===============================
   ENGINEER: Update incident status
================================ */
if ($role === 'engineer' && isset($_POST['incident_id'], $_POST['status'])) {

    $incident_id = $_POST['incident_id'];
    $status      = $_POST['status'];

    if (in_array($status, ['open', 'investigating', 'closed'])) {
        $stmt = $conn->prepare(
            "UPDATE incident_reports
             SET status = ?, engineer_id = ?
             WHERE id = ?"
        );
        $stmt->bind_param("sii", $status, $userId, $incident_id);
        $stmt->execute();
    }
}

/* ===============================
   FETCH DATA
================================ */

// Gates for dropdown
$gates = $conn->query("SELECT id, gate_code FROM gates");

// Incident list
if ($role === 'operator') {
    $stmt = $conn->prepare(
        "SELECT i.*, g.gate_code
         FROM incident_reports i
         JOIN gates g ON i.gate_id = g.id
         WHERE i.operator_id = ?
         ORDER BY i.created_at DESC"
    );
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $incidents = $stmt->get_result();
} else {
    $incidents = $conn->query(
        "SELECT i.*, g.gate_code, u.username AS operator_name
         FROM incident_reports i
         JOIN gates g ON i.gate_id = g.id
         JOIN users u ON i.operator_id = u.id
         ORDER BY i.created_at DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Incident Reports</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6f8;min-height:100vh}
.header{
    background:#e5533d;color:white;padding:15px 30px;
    display:flex;justify-content:space-between;align-items:center
}
.container{padding:30px}
h2,h3{margin-bottom:15px}
.message{margin-bottom:15px;color:#d9534f}
form{background:white;padding:20px;border-radius:8px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);margin-bottom:30px}
input, select, textarea, button{
    width:100%;padding:10px;margin-bottom:15px;
    border:1px solid #ccc;border-radius:5px;font-size:14px
}
button{background:#e5533d;color:white;border:none;cursor:pointer}
button:hover{background:#c94430}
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
    <h2>Incident Reports</h2>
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
    <h3>Report Incident</h3>

    <select name="gate_id" required>
        <option value="">Select Gate</option>
        <?php while ($g = $gates->fetch_assoc()): ?>
            <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['gate_code']) ?></option>
        <?php endwhile; ?>
    </select>

    <select name="incident_type" required>
        <option value="">Select Incident Type</option>
        <option value="obstruction">Obstruction</option>
        <option value="emergency_button">Emergency Button Pressed</option>
        <option value="unauthorized_access">Unauthorized Access</option>
        <option value="passenger_fall">Passenger Fall</option>
        <option value="other">Other</option>
    </select>

    <textarea name="description" placeholder="Describe the incident..." required></textarea>

    <button type="submit" name="create_incident">Submit Incident</button>
</form>
<?php endif; ?>

<!-- ===============================
     INCIDENT HISTORY
=============================== -->
<h3>Incident History</h3>

<table>
<tr>
    <th>Gate</th>
    <?php if ($role === 'engineer'): ?><th>Reported By</th><?php endif; ?>
    <th>Type</th>
    <th>Description</th>
    <th>Status</th>
    <th>Date</th>
    <?php if ($role === 'engineer'): ?><th>Action</th><?php endif; ?>
</tr>

<?php while ($i = $incidents->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($i['gate_code']) ?></td>

    <?php if ($role === 'engineer'): ?>
        <td><?= htmlspecialchars($i['operator_name']) ?></td>
    <?php endif; ?>

    <td><?= strtoupper(str_replace('_',' ', $i['incident_type'])) ?></td>
    <td><?= htmlspecialchars($i['description']) ?></td>
    <td class="status"><?= htmlspecialchars($i['status']) ?></td>
    <td><?= htmlspecialchars($i['created_at']) ?></td>

    <?php if ($role === 'engineer'): ?>
    <td>
        <?php if ($i['status'] !== 'closed'): ?>
        <form method="POST" style="margin:0">
            <input type="hidden" name="incident_id" value="<?= $i['id'] ?>">
            <select name="status">
                <option value="open">Open</option>
                <option value="investigating">Investigating</option>
                <option value="closed">Closed</option>
            </select>
            <button type="submit">Update</button>
        </form>
        <?php else: ?>
            ✔ Closed
        <?php endif; ?>
    </td>
    <?php endif; ?>
</tr>
<?php endwhile; ?>
</table>

</div>

</body>
</html>


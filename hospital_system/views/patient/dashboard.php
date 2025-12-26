<?php
// ------------------------------
// ERROR REPORTING
// ------------------------------
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ------------------------------
// SESSION & DB
// ------------------------------
session_start();
require_once('../../config/db_connect.php');

// ------------------------------
// PATIENT AUTH CHECK
// ------------------------------
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../../index.php");
    exit();
}

$patient_id = $_SESSION['user_id'];

// ------------------------------
// HANDLE APPOINTMENT REQUEST
// ------------------------------
if (isset($_POST['request_appointment'])) {

    if (empty($_POST['doctor_id']) || empty($_POST['appointment_date'])) {
        die("Doctor and date are required.");
    }

    $doctor_id = (int) $_POST['doctor_id']; // from doctors_profile
    $rawDate = $_POST['appointment_date'];
    $appointment_date = date('Y-m-d H:i:s', strtotime($rawDate));
    $reason = trim($_POST['reason']);

    $stmt = $conn->prepare(
        "INSERT INTO appointments 
         (patient_id, doctor_id, appointment_date, reason, status)
         VALUES (?, ?, ?, ?, 'Pending')"
    );

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $reason);

    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }

    header("Location: dashboard.php?success=1");
    exit();
}

// ------------------------------
// FETCH DOCTORS
// ------------------------------
$doctors = $conn->query("
    SELECT dp.doctor_id, u.full_name
    FROM doctors_profile dp
    JOIN users u ON dp.user_id = u.user_id
    WHERE u.role = 'doctor' AND u.is_active = 1
    ORDER BY u.full_name ASC
");

// ------------------------------
// FETCH PATIENT APPOINTMENTS
// ------------------------------
$stmt = $conn->prepare("
    SELECT a.appointment_date, a.status, a.reason, u.full_name AS doctor_name
    FROM appointments a
    JOIN doctors_profile dp ON a.doctor_id = dp.doctor_id
    JOIN users u ON dp.user_id = u.user_id
    WHERE a.patient_id = ?
    ORDER BY a.appointment_date DESC
");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$appointments = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; font-family: 'Poppins', sans-serif; }
body { margin: 0; background: #f3f4f6; }
.container { margin-left: 260px; padding: 25px; }
h1 { color: #0f766e; }
.card { background: #fff; border-radius: 14px; padding: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); margin-bottom: 25px; }
label { display: block; margin-top: 10px; font-weight: 500; }
input, select, textarea { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #d1d5db; margin-top: 5px; }
textarea { resize: vertical; }
button { margin-top: 15px; padding: 10px; background: #0f766e; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; }
button:hover { background: #115e59; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px; font-size: 14px; }
th { background: #0f766e; color: #fff; text-align: left; }
tr:nth-child(even) { background: #f9fafb; }
.badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; color: #fff; }
.Pending { background: #f59e0b; }
.Completed { background: #16a34a; }
.Cancelled { background: #dc2626; }
.success { color: #16a34a; font-weight: 500; }
</style>
</head>
<body>

<div class="container">

<h1>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></h1>
<a  href="../../modules/logout.php">Logout</a>

<?php if (isset($_GET['success'])): ?>
<p class="success">Appointment request submitted successfully.</p>
<?php endif; ?>

<!-- REQUEST APPOINTMENT -->
<div class="card">
<h3>Request Appointment</h3>

<form method="POST">
    <label>Select Doctor</label>
    <select name="doctor_id" required>
        <option value="">-- Select Doctor --</option>
        <?php while ($doc = $doctors->fetch_assoc()): ?>
            <option value="<?= $doc['doctor_id'] ?>">
                <?= htmlspecialchars($doc['full_name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Appointment Date & Time</label>
    <input type="datetime-local" name="appointment_date" required>

    <label>Reason</label>
    <textarea name="reason" rows="3"></textarea>

    <button type="submit" name="request_appointment">
        Request Appointment
    </button>
</form>
</div>

<!-- APPOINTMENT HISTORY -->
<div class="card">
<h3>My Appointments</h3>

<table>
<thead>
<tr>
    <th>Doctor</th>
    <th>Date & Time</th>
    <th>Reason</th>
    <th>Status</th>
</tr>
</thead>
<tbody>

<?php if ($appointments->num_rows > 0): ?>
<?php while ($row = $appointments->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['doctor_name']) ?></td>
    <td><?= date('Y-m-d H:i', strtotime($row['appointment_date'])) ?></td>
    <td><?= htmlspecialchars($row['reason'] ?? '-') ?></td>
    <td>
        <span class="badge <?= $row['status'] ?>">
            <?= $row['status'] ?>
        </span>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="4">No appointments yet.</td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>

</div>

</body>
</html>

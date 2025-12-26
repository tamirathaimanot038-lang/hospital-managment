<?php
session_start();
require_once('../../config/db_connect.php');

/* ===============================
   ADMIN AUTH CHECK
================================ */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

/* ===============================
   HANDLE STATUS UPDATE
================================ */
if (isset($_POST['update_status'])) {
    $appointmentId = (int) $_POST['appointment_id'];
    $status = $_POST['status'];

    $allowed = ['Pending', 'Completed', 'Cancelled'];
    if (in_array($status, $allowed)) {
        $stmt = $conn->prepare(
            "UPDATE appointments SET status = ? WHERE appointment_id = ?"
        );
        $stmt->bind_param("si", $status, $appointmentId);
        $stmt->execute();
    }
    header("Location: manage_appointments.php");
    exit();
}

/* ===============================
   HANDLE DELETE
================================ */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM appointments WHERE appointment_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_appointments.php");
    exit();
}

/* ===============================
   FETCH APPOINTMENTS
================================ */
$sql = "
SELECT 
    a.appointment_id,
    a.appointment_date,
    a.status,
    a.reason,
    p.full_name AS patient_name,
    d.full_name AS doctor_name
FROM appointments a
LEFT JOIN users p ON a.patient_id = p.user_id
LEFT JOIN users d ON a.doctor_id = d.user_id
ORDER BY a.appointment_date DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Appointments | Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
        margin: 0;
        background: #f3f4f6;
    }

    .container {
        margin-left: 260px;
        padding: 25px;
    }

    h1 {
        color: #0f766e;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        background: #fff;
        border-radius: 12px;
        border-collapse: collapse;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    th, td {
        padding: 14px;
        font-size: 14px;
    }

    th {
        background: #0f766e;
        color: #fff;
        text-align: left;
    }

    tr:nth-child(even) {
        background: #f9fafb;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        color: #fff;
    }

    .Pending { background: #f59e0b; }
    .Completed { background: #16a34a; }
    .Cancelled { background: #dc2626; }

    select {
        padding: 5px;
        border-radius: 6px;
    }

    .btn {
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        color: #fff;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-update { background: #2563eb; }
    .btn-delete { background: #991b1b; }

    .btn-update:hover { background: #1e40af; }
    .btn-delete:hover { background: #7f1d1d; }

    .top-bar {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .back {
        text-decoration: none;
        color: #0f766e;
        font-weight: 500;
    }
</style>
</head>
<body>

<div class="container">

<div class="top-bar">
    <h1>Manage Appointments</h1>
    <a href="admin_dashboard.php" class="back">← Back to Dashboard</a>
</div>

<table>
<thead>
<tr>
    <th>#</th>
    <th>Patient</th>
    <th>Doctor</th>
    <th>Date & Time</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>

<?php if ($result->num_rows > 0): ?>
<?php $i = 1; while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($row['patient_name'] ?? 'N/A') ?></td>
    <td><?= htmlspecialchars($row['doctor_name'] ?? 'N/A') ?></td>
    <td><?= date('Y-m-d H:i', strtotime($row['appointment_date'])) ?></td>
    <td><?= htmlspecialchars($row['reason'] ?? '-') ?></td>
    <td>
        <span class="badge <?= $row['status'] ?>">
            <?= $row['status'] ?>
        </span>
    </td>
    <td>
        <form method="POST" style="display:inline;">
            <input type="hidden" name="appointment_id" value="<?= $row['appointment_id'] ?>">
            <select name="status">
                <option <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option <?= $row['status']=='Completed'?'selected':'' ?>>Completed</option>
                <option <?= $row['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
            </select>
            <button name="update_status" class="btn btn-update">Update</button>
        </form>

        <a class="btn btn-delete"
           onclick="return confirm('Delete this appointment?');"
           href="?delete=<?= $row['appointment_id'] ?>">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="7">No appointments found.</td>
</tr>
<?php endif; ?>

</tbody>
</table>

</div>
</body>
</html>

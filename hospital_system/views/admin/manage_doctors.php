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
   HANDLE ACTIONS
================================ */
if (isset($_GET['action'], $_GET['id'])) {
    $doctorId = (int) $_GET['id'];

    if ($_GET['action'] === 'toggle') {
        $stmt = $conn->prepare(
            "UPDATE users SET is_active = IF(is_active = 1, 0, 1)
             WHERE user_id = ? AND role = 'doctor'"
        );
        $stmt->bind_param("i", $doctorId);
        $stmt->execute();
        header("Location: manage_doctors.php");
        exit();
    }

    if ($_GET['action'] === 'delete') {
        // Safety: prevent deleting yourself
        if ($doctorId !== $_SESSION['user_id']) {
            $stmt = $conn->prepare(
                "DELETE FROM users WHERE user_id = ? AND role = 'doctor'"
            );
            $stmt->bind_param("i", $doctorId);
            $stmt->execute();
        }
        header("Location: manage_doctors.php");
        exit();
    }
}

/* ===============================
   FETCH DOCTORS
================================ */
$stmt = $conn->prepare(
    "SELECT user_id, username, full_name, email, is_active, created_at
     FROM users
     WHERE role = 'doctor'
     ORDER BY created_at DESC"
);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Doctors | Admin</title>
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
            background: #ffffff;
            border-radius: 12px;
            border-collapse: collapse;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        th, td {
            padding: 14px;
            font-size: 14px;
            text-align: left;
        }

        th {
            background: #0f766e;
            color: #ffffff;
        }

        tr:nth-child(even) {
            background: #f9fafb;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            color: #ffffff;
        }

        .active { background: #16a34a; }
        .inactive { background: #dc2626; }

        .btn {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            text-decoration: none;
            color: #ffffff;
            margin-right: 5px;
        }

        .btn-toggle { background: #2563eb; }
        .btn-delete { background: #991b1b; }

        .btn-toggle:hover { background: #1e40af; }
        .btn-delete:hover { background: #7f1d1d; }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        <h1>Manage Doctors</h1>
        <a href="admin_dashboard.php" class="back">← Back to Dashboard</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
                <td>
                    <?php if ($row['is_active']): ?>
                        <span class="badge active">Active</span>
                    <?php else: ?>
                        <span class="badge inactive">Inactive</span>
                    <?php endif; ?>
                </td>
                <td><?= date('Y-m-d', strtotime($row['created_at'])) ?></td>
                <td>
                    <a class="btn btn-toggle"
                       href="?action=toggle&id=<?= $row['user_id'] ?>">
                       Toggle
                    </a>

                    <?php if ($row['user_id'] != $_SESSION['user_id']): ?>
                        <a class="btn btn-delete"
                           onclick="return confirm('Delete this doctor?');"
                           href="?action=delete&id=<?= $row['user_id'] ?>">
                           Delete
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No doctors found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>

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
    $userId = (int) $_GET['id'];

    if ($_GET['action'] === 'toggle') {
        $stmt = $conn->prepare(
            "UPDATE users SET is_active = IF(is_active = 1, 0, 1) WHERE user_id = ?"
        );
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        header("Location: manage_users.php");
        exit();
    }

    if ($_GET['action'] === 'delete') {
        // Prevent admin deleting himself
        if ($userId !== $_SESSION['user_id']) {
            $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
        }
        header("Location: manage_users.php");
        exit();
    }
}

/* ===============================
   FETCH USERS
================================ */
$result = $conn->query(
    "SELECT user_id, username, full_name, email, role, is_active, created_at 
     FROM users 
     ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | Admin</title>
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
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #0f766e;
            color: #fff;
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

        .active { background: #16a34a; }
        .inactive { background: #dc2626; }

        .btn {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            text-decoration: none;
            color: #fff;
            margin-right: 5px;
        }

        .btn-toggle { background: #2563eb; }
        .btn-delete { background: #991b1b; }

        .btn-delete:hover { background: #7f1d1d; }
        .btn-toggle:hover { background: #1e40af; }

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
        <h1>Manage Users</h1>
        <a href="admin_dashboard.php" class="back">← Back to Dashboard</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Created</th>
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
                <td><?= ucfirst($row['role']) ?></td>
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
                           onclick="return confirm('Delete this user?');"
                           href="?action=delete&id=<?= $row['user_id'] ?>">
                           Delete
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8">No users found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>

<?php
session_start();

/* ===============================
   AUTHORIZATION CHECK
================================ */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

$fullName = $_SESSION['full_name'];
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Hospital System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #f3f4f6;
            color: #1f2937;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            background: #0f766e;
            padding: 20px;
            color: #fff;
        }

        .sidebar h2 {
            margin-top: 0;
            font-size: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding-bottom: 15px;
        }

        .sidebar a {
            display: block;
            color: #e5e7eb;
            text-decoration: none;
            padding: 12px 10px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
        }

        /* Main Content */
        .main {
            margin-left: 260px;
            padding: 25px;
        }

        .header {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #0f766e;
        }

        .header p {
            margin: 5px 0 0;
            color: #6b7280;
        }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin: 0;
            font-size: 16px;
            color: #374151;
        }

        .card span {
            display: block;
            margin-top: 10px;
            font-size: 26px;
            font-weight: 600;
            color: #0f766e;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }

        /* Logout */
        .logout {
            margin-top: 30px;
            background: #991b1b;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
        }

        .logout a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
        }

        .logout:hover {
            background: #7f1d1d;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Admin Panel</h2>

    <a href="#">Dashboard</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_doctors.php">Doctors</a>
    <a href="manage_patients.php">Patients</a>
    <a href="manage_appointments.php">Appointments</a>
    <a href="#">Reports</a>

    <div class="logout">
        <a href="../../modules/logout.php">Logout</a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <!-- HEADER -->
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($fullName); ?> 👋</h1>
        <p>Username: <?php echo htmlspecialchars($username); ?> | Role: Admin</p>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class="cards">
        <div class="card">
            <h3>Total Users</h3>
            <span>--</span>
        </div>

        <div class="card">
            <h3>Doctors</h3>
            <span>--</span>
        </div>

        <div class="card">
            <h3>Patients</h3>
            <span>--</span>
        </div>

        <div class="card">
            <h3>Appointments</h3>
            <span>--</span>
        </div>
    </div>

    <div class="footer">
        © <?php echo date('Y'); ?> Hospital Management System
    </div>

</div>

</body>
</html>

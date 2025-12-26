<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../../index.php"); exit();
}
include '../../config/db_connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <title>Doctor Portal</title>
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include '../../includes/sidebar.php'; ?>
        <main class="content">
            <h2>Doctor's Dashboard</h2>
            <p>Welcome, Dr. <?php echo $_SESSION['full_name']; ?></p>
            
            <div class="stats-container">
                <div class="stat-card"><h3>8</h3><p>Appointments Today</p></div>
                <div class="stat-card"><h3>3</h3><p>Pending Reports</p></div>
            </div>

            <h3>Patient Queue</h3>
            <table>
                <tr><th>Time</th><th>Patient Name</th><th>Reason</th><th>Action</th></tr>
                <tr>
                    <td>10:00 AM</td>
                    <td>Abebe Kebede</td>
                    <td>Checkup</td>
                    <td><button class="btn-login" style="padding: 5px 10px;">Treat</button></td>
                </tr>
            </table>
        </main>
    </div>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
    header("Location: ../../index.php"); exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <title>Receptionist Portal</title>
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include '../../includes/sidebar.php'; ?>
        <main class="content">
            <h2>Reception Desk</h2>
            <div class="action-bar" style="margin-bottom: 20px;">
                <button class="btn-login" style="width: auto;">+ Register New Patient</button>
                <button class="btn-login" style="width: auto; background: #27ae60;">Book Appointment</button>
            </div>

            <h3>Quick Patient Lookup</h3>
            <input type="text" placeholder="Search by name or phone..." style="width: 100%; padding: 10px; margin-bottom: 20px;">
            
            </main>
    </div>
</body>
</html>
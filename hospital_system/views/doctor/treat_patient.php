<?php
session_start();
require_once('../../config/db_connect.php');

// 1. ሴኩሪቲ፡ ዶክተር መሆኑን ማረጋገጥ
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../../index.php");
    exit();
}

// 2. የታካሚውን መለያ (ID) ከ URL መቀበል
$appt_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : null;

if (!$appt_id) {
    die("ስህተት፡ የታካሚው መለያ አልተገኘም።");
}

// 3. የታካሚውን መረጃ ከዳታቤዝ ማውጣት
$query = "SELECT a.*, p.full_name FROM appointments a 
          JOIN patients p ON a.patient_id = p.patient_id 
          WHERE a.appointment_id = '$appt_id'";
$result = $conn->query($query);
$patient = $result->fetch_assoc();

// 4. ፎርሙ ሲላክ (Submit ሲደረግ) መረጃውን መመዝገብ
if (isset($_POST['save_record'])) {
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription']);
    $patient_id = $patient['patient_id'];
    $doctor_id = $patient['doctor_id'];

    // ህክምናውን በ medical_records ሰንጠረዥ ውስጥ መመዝገብ
    $sql_insert = "INSERT INTO medical_records (patient_id, doctor_id, diagnosis, prescription) 
                   VALUES ('$patient_id', '$doctor_id', '$diagnosis', '$prescription')";
    
    // የቀጠሮውን ሁኔታ ወደ 'Completed' መቀየር
    $sql_update = "UPDATE appointments SET status = 'Completed' WHERE appointment_id = '$appt_id'";

    if ($conn->query($sql_insert) && $conn->query($sql_update)) {
        header("Location: dashboard.php?msg=success");
        exit();
    } else {
        $error = "መረጃውን መመዝገብ አልተቻለም፦ " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <title>ምርመራ መመዝገቢያ | HMS</title>
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include '../../includes/sidebar.php'; ?>

        <main class="content">
            <h2>የታካሚ ምርመራ መመዝገቢያ</h2>
            <p>ታካሚ፦ <strong><?php echo $patient['full_name']; ?></strong></p>

            <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

            <div class="form-container">
                <form action="" method="POST">
                    <div class="input-group">
                        <label>የምርመራ ውጤት (Diagnosis)</label>
                        <textarea name="diagnosis" rows="5" required placeholder="የበሽታውን አይነት እዚህ ይጻፉ..."></textarea>
                    </div>

                    <div class="input-group">
                        <label>የታዘዘ መድሃኒት (Prescription)</label>
                        <textarea name="prescription" rows="5" required placeholder="የታዘዙ መድሃኒቶችን ዝርዝር እዚህ ይጻፉ..."></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="save_record" class="btn-login">መረጃውን መዝግብ</button>
                        <a href="dashboard.php" class="btn-cancel">ተመለስ</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
<?php
session_start();
require_once('../config/db_connect.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // 1. Prepare SQL (SAFE)
    $stmt = $conn->prepare(
        "SELECT user_id, username, password_hash, full_name, role, is_active
         FROM users
         WHERE username = ?
         LIMIT 1"
    );

    if (!$stmt) {
        die("SQL Prepare Failed: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // 2. User exists?
    if ($result->num_rows === 1) {

        $row = $result->fetch_assoc();

        // 3. Check account status
        if ((int)$row['is_active'] !== 1) {
            header("Location: ../index.php?error=account_inactive");
            exit();
        }

        // 4. Verify password (HASH ONLY)
        if (password_verify($password, $row['password_hash'])) {

            session_regenerate_id(true);

            // 5. Set session values
            $_SESSION['user_id']   = $row['user_id'];
            $_SESSION['username']  = $row['username'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['role']      = strtolower($row['role']);

            // 6. Redirect by role
            switch ($_SESSION['role']) {
                case 'admin':
                    header("Location: ../views/admin/admin_dashboard.php");
                    break;

                case 'doctor':
                    header("Location: ../views/doctor/dashboard.php");
                    break;

                case 'receptionist':
                    header("Location: ../views/reception/dashboard.php");
                    break;

                case 'patient':
                    header("Location: ../views/patient/dashboard.php");
                    break;

                default:
                    session_destroy();
                    header("Location: ../index.php?error=invalid_role");
            }
            exit();

        } else {
            // Wrong password
            header("Location: ../index.php?error=invalid_credentials");
            exit();
        }

    } else {
        // User not found
        header("Location: ../index.php?error=user_not_found");
        exit();
    }

} else {
    header("Location: ../index.php");
    exit();
}

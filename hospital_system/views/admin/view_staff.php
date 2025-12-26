<?php
include '../../config/db_connect.php';

$sql = "SELECT user_id, username, full_name, role, is_active FROM users WHERE role != 'patient'";
$result = $conn->query($sql);
?>

<div class="card">
    <h3>የሰራተኞች ዝርዝር (Staff Management)</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>ሙሉ ስም</th>
                <th>የስራ ድርሻ (Role)</th>
                <th>ሁኔታ (Status)</th>
                <th>ድርጊት (Action)</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['user_id']; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><span class="badge"><?php echo ucfirst($row['role']); ?></span></td>
                <td><?php echo $row['is_active'] ? 'Active' : 'Inactive'; ?></td>
                <td>
                    <button class="btn-edit">Edit</button>
                    <button class="btn-delete">Disable</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
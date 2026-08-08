<?php 
session_start();
include 'db.php'; 


$sql = "SELECT Leave_id, student_id, name, email, Leave_from, Leave_to, reason, status 
        FROM student_leave 
        ORDER BY Leave_id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Faculty - View Student Leaves</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #f8ffae, #43c6ac);
            padding: 20px;
        }
        h1 { color: #004d40; text-align: center; margin-bottom: 25px; }
        .message { text-align: center; font-weight: bold; margin-bottom: 20px; color: blue; }
        table { border-collapse: collapse; width: 100%; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: center; }
        th { background-color: #004d40; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .status-pending { color: orange; font-weight: bold; }
        .status-approved { color: green; font-weight: bold; }
        .status-rejected { color: red; font-weight: bold; }
        .action-btn { padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer; color: white; margin: 2px; }
        .approve { background-color: green; }
        .approve:hover { background-color: darkgreen; }
        .reject { background-color: red; }
        .reject:hover { background-color: darkred; }
        @media (max-width: 768px) {
            th, td { font-size: 14px; padding: 10px; }
            .action-btn { padding: 5px 8px; font-size: 13px; }
        }
    </style>
</head>
<body>
    <h1>Student Leave Applications</h1>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="message"><?= $_SESSION['msg']; ?></div>
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Email</th>
            <th>From</th>
            <th>To</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['Leave_id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= $row['Leave_from'] ?></td>
                    <td><?= $row['Leave_to'] ?></td>
                    <td><?= htmlspecialchars($row['reason']) ?></td>
                    <td class="status-<?= strtolower($row['status']) ?>">
                        <?= $row['status'] ?>
                    </td>
                    <td>
                        <?php if ($row['status'] === 'Pending'): ?>
                            <form method="POST" action="update_leave_status.php" style="display:inline;">
                                <input type="hidden" name="Leave_id" value="<?= $row['Leave_id'] ?>">
                                <input type="hidden" name="status" value="Approved">
                                <button type="submit" class="action-btn approve">Approve</button>
                            </form>
                            <form method="POST" action="update_leave_status.php" style="display:inline;">
                                <input type="hidden" name="Leave_id" value="<?= $row['Leave_id'] ?>">
                                <input type="hidden" name="status" value="Rejected">
                                <button type="submit" class="action-btn reject">Reject</button>
                            </form>
                        <?php else: ?>
                            <span>-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8">No leave applications found</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>

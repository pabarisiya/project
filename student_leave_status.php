<?php
session_start();
include 'db.php';


if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];


$stmt = $conn->prepare("SELECT Leave_id, Leave_from, Leave_to, reason, status 
                        FROM student_leave 
                        WHERE student_id = ? 
                        ORDER BY Leave_id DESC");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Leave Applications</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
            text-shadow: 1px 1px 5px rgba(0,0,0,0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffffee;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #6a11cb;
            color: #fff;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .status-Pending {
            color: orange;
            font-weight: bold;
        }
        .status-Approved {
            color: green;
            font-weight: bold;
        }
        .status-Rejected {
            color: red;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            th, td {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<h1>My Leave Applications</h1>

<table>
    <tr>
        <th>ID</th>
        <th>From</th>
        <th>To</th>
        <th>Reason</th>
        <th>Status</th>
    </tr>
    <?php if($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['Leave_id'] ?></td>
                <td><?= $row['Leave_from'] ?></td>
                <td><?= $row['Leave_to'] ?></td>
                <td><?= htmlspecialchars($row['reason']) ?></td>
                <td class="status-<?= $row['status'] ?>"><?= $row['status'] ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5">No leave applications found</td></tr>
    <?php endif; ?>
</table>

</body>
</html>

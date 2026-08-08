<?php
session_start();
include 'db.php';


if (!isset($_SESSION['student_id'])) {
    die("❌ Student not logged in. Please <a href='s_login.php'>login</a>.");
}

$student_id = $_SESSION['student_id'];


$sql = "SELECT a.attendance_date, s.subject_name, a.status 
        FROM attendance a
        JOIN subjects s ON a.subject_id = s.subject_id
        WHERE a.student_id = ?
        ORDER BY a.attendance_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Attendance</title>
<style>
body {font-family: Arial; background:#f4f4f4; padding:30px;}
table {width:100%; border-collapse: collapse; background:white; border-radius:8px; overflow:hidden;}
th, td {padding:12px; border:1px solid #ccc; text-align:center;}
th {background:#1e3a5f; color:white;}
</style>
</head>
<body>
<h2>Welcome, <?php echo $_SESSION['student_name']; ?></h2>
<h3>Your Attendance</h3>
<table>
    <tr>
        <th>Date</th>
        <th>Subject</th>
        <th>Status</th>
    </tr>
    <?php
    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['attendance_date']}</td>
                    <td>{$row['subject_name']}</td>
                    <td>{$row['status']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No attendance records found.</td></tr>";
    }
    ?>
</table>
</body>
</html>

<?php
session_start();
include 'db.php'; 


if (isset($_POST['Leave_id'], $_POST['status'])) {
    $leave_id = intval($_POST['Leave_id']);
    $status   = $_POST['status']; 

   
    if (!in_array($status, ['Approved', 'Rejected'])) {
        $_SESSION['msg'] = "Invalid status!";
        header("Location: check_leave.php");
        exit;
    }

   
    $stmt = $conn->prepare("UPDATE student_leave SET status = ? WHERE Leave_id = ?");
    if ($stmt) {
        $stmt->bind_param("si", $status, $leave_id);
        if ($stmt->execute()) {
            $_SESSION['msg'] = "Leave status updated successfully!";
        } else {
            $_SESSION['msg'] = "Error updating leave status: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['msg'] = "SQL prepare failed: " . $conn->error;
    }
} else {
    $_SESSION['msg'] = "Invalid request!";
}


header("Location: check_leave.php");
exit;
?>

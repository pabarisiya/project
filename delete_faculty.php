<?php
include 'db.php';

if (isset($_GET['id'])) {
    $faculty_id = intval($_GET['id']);

    
    $stmt = $conn->prepare("DELETE FROM faculty WHERE faculty_id = ?");
    $stmt->bind_param("i", $faculty_id);

    if ($stmt->execute()) {
        echo "<script>alert('Faculty deleted successfully'); window.location='faculty_list.php';</script>";
    } else {
        echo "<script>alert('Error deleting faculty'); window.location='faculty_list.php';</script>";
    }

    $stmt->close();
} else {
    header("Location: faculty_list.php");
}
?>

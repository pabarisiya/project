<?php
include 'db.php';

if (isset($_GET['id'])) {
    $student_id = intval($_GET['id']);

    
    $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $student_id);

    if ($stmt->execute()) {
        echo "<script>alert('Student deleted successfully'); window.location='manage_students.php';</script>";
    } else {
        echo "<script>alert('Error deleting student'); window.location='manage_students.php';</script>";
    }

    $stmt->close();
} else {
    header("Location: manage_students.php");
}
?>

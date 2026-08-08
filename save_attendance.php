<?php
session_start();
include 'db.php';


if (!isset($_SESSION['faculty_id']) || empty($_SESSION['faculty_id'])) {
    die("❌ Faculty not logged in.");
}

$faculty_id = intval($_SESSION['faculty_id']); // Use session ID

if ($_SERVER['REQUEST_METHOD'] == "POST") {
   
    if (!isset($_POST['subject_id'], $_POST['date'], $_POST['attendance'])) {
        die("⚠️ Missing required data.");
    }

    $subject_id = intval($_POST['subject_id']);
    $date = $conn->real_escape_string($_POST['date']);
    $attendance = $_POST['attendance'];

    if (!is_array($attendance) || empty($attendance)) {
        die("⚠️ No attendance data submitted.");
    }

    foreach ($attendance as $student_id => $status) {
        $student_id = intval($student_id);
        $status = $conn->real_escape_string($status);

      
        $check_student = $conn->query("SELECT student_id FROM students WHERE student_id = $student_id");
        if ($check_student->num_rows == 0) continue; // skip invalid student_id

      
        $check = $conn->query("
            SELECT attendance_id 
            FROM attendance 
            WHERE student_id = $student_id
              AND subject_id = $subject_id
              AND faculty_id = $faculty_id
              AND attendance_date = '$date'
        ");

        if ($check && $check->num_rows > 0) {
        
            $update = $conn->query("
                UPDATE attendance 
                SET status = '$status'
                WHERE student_id = $student_id
                  AND subject_id = $subject_id
                  AND faculty_id = $faculty_id
                  AND attendance_date = '$date'
            ");
            if (!$update) {
                die("❌ Update Error: " . $conn->error);
            }
        } else {
        
            $insert = $conn->query("
                INSERT INTO attendance (student_id, subject_id, faculty_id, attendance_date, status)
                VALUES ($student_id, $subject_id, $faculty_id, '$date', '$status')
            ");
            if (!$insert) {
                die("❌ Insert Error: " . $conn->error);
            }
        }
    }

    echo "<script>
        alert('✅ Attendance saved successfully!');
        window.location.href='f_dashboard.php?page=attendance';
    </script>";

} else {
    header("Location: f_dashboard.php?page=attendance");
    exit;
}
?>

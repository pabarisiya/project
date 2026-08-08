<?php
session_start();
include 'db.php';

// Check if faculty is logged in
/*if(!isset($_SESSION['faculty_id'])){
    die("Faculty not logged in");
}*/

$result = null;
$faculty_id = $_SESSION['faculty_id'];

if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['course_name'])){
    $course_name = $_POST['course_name'];
    $semester    = $_POST['semester'];
    $division    = $_POST['division'];
    $subject_id  = $_POST['subject_id'];

    $sql = "SELECT * FROM students 
            WHERE LOWER(course_name)=LOWER('$course_name') 
            AND sem_name='$semester' 
            AND LOWER(div_name)=LOWER('$division')";

    $result = $conn->query($sql);
    if(!$result) die("Query Failed: ".$conn->error);
}
?>
<form method="POST" action="">
    <select name="course_name" required>
        <option value="">Select Course</option>
        <option value="BCA">BCA</option>
        <option value="BBA">BBA</option>
    </select>
    <input type="number" name="semester" placeholder="Semester" required>
    <input type="text" name="division" placeholder="Division" required>
    <select name="subject_id" required>
        <option value="">Select Subject</option>
        <?php
        $subjects = $conn->query("SELECT * FROM subjects");
        while($s = $subjects->fetch_assoc()){
            echo "<option value='{$s['subject_id']}'>{$s['subject_name']}</option>";
        }
        ?>
    </select>
    <input type="submit" value="Show Students">
</form>

<?php if($result && $result->num_rows > 0){ ?>
<form method="POST" action="save_attendance.php">
    <input type="hidden" name="faculty_id" value="<?php echo $faculty_id; ?>">
    <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
    <input type="date" name="attendance_date" required>

    <table border="1">
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Status</th>
        </tr>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['rollno']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td>
                <select name="attendance[<?php echo $row['student_id']; ?>]">
                    <option value="Present">Present</option>
                    <option value="Absent">Absent</option>
                    <option value="Leave">Leave</option>
                </select>
            </td>
        </tr>
        <?php } ?>
    </table>
    <input type="submit" value="Save Attendance">
</form>
<?php } ?>

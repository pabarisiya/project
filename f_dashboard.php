<?php
session_start();
include 'db.php';

/*if (!isset($_SESSION['faculty_id'])) {
    die("❌ Faculty not logged in.");
}*/

$result = null; 
$course_name = $semester = $division = $subject_id = '';

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['course_name'])) {
    $course_name = $_POST['course_name'];
    $semester    = $_POST['semester'];
    $division    = $_POST['division'];
    $subject_id  = $_POST['subject_id'];

    $sql = "SELECT * FROM students 
            WHERE LOWER(course_name) = LOWER(?) 
              AND sem_name = ? 
              AND LOWER(div_name) = LOWER(?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sis", $course_name, $semester, $division);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty Dashboard</title>
    <style>
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            display: flex;
            min-height: 100vh;
            color: #2c3e50;
        }

        
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #2c3e50, #34495e);
            color: #fff;
            height: 100vh;
            padding: 25px 15px;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar h2 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 35px;
            letter-spacing: 1px;
            color: #f1c40f;
        }

        .nav-links {
            flex: 1;
        }

        .nav-link {
            display: block;
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 15px;
            margin: 8px 0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background-color: #1abc9c;
            color: #fff;
            transform: translateX(4px);
        }

        .nav-link span {
            margin-left: 8px;
        }

        .logout-link {
            background-color: #e74c3c;
            text-align: center;
        }

        .logout-link:hover {
            background-color: #c0392b;
        }

       
        .main-content {
            margin-left: 270px;
            padding: 40px;
            flex: 1;
            background: #fdfdfd;
            border-left: 1px solid #e0e0e0;
            animation: fadeIn 0.8s ease-in-out;
        }

        .main-content h1 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .main-content p {
            font-size: 16px;
            color: #555;
            line-height: 1.6;
        }

        
        form {
            margin-top: 20px;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: 1px solid #e0e0e0;
        }

        select, input[type="text"], input[type="number"], input[type="date"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: 0.3s;
        }

        select:focus, input:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 5px rgba(52,152,219,0.3);
        }

        input[type="submit"] {
            background: linear-gradient(90deg, #3498db, #2980b9);
            color: white;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background: linear-gradient(90deg, #2980b9, #3498db);
            transform: translateY(-2px);
        }

        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        th, td {
            border: 1px solid #eee;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #3498db;
            color: white;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                flex-direction: row;
                justify-content: space-around;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            form {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    
    <div class="sidebar">
        <div>
            <h2>📚 Faculty Panel</h2>
            <div class="nav-links">
                <a class="nav-link" href="f_dashboard.php">🏠 <span>Dashboard</span></a>
                <a class="nav-link" href="f_dashboard.php?page=attendance">🗓️ <span>Take Attendance</span></a>
                <a class="nav-link" href="check_leave.php">📅 <span>Check Leave</span></a>
                <a class="nav-link" href="f_profile.php">👤 <span>Profile</span></a>
            </div>
        </div>
        <a class="nav-link logout-link" href="f_Logout.php">📕 <span>Logout</span></a>
    </div>

    
    <div class="main-content">
        <h1>Welcome, Faculty 👋</h1>
        <?php
        if (isset($_GET['page']) && $_GET['page'] == "attendance") {
        ?>
            <h2>Select Class for Attendance</h2>
            <form method="POST">
                Course:
                <select name="course_name" required>
                    <option value="">-- Select Course --</option>
                    <option value="BCA" <?php if(isset($course_name) && strtolower($course_name)=="bca") echo "selected"; ?>>BCA</option>
                </select>

                Semester:
                <input type="number" name="semester" value="<?php echo isset($semester) ? $semester : ''; ?>" required>

                Division:
                <input type="text" name="division" value="<?php echo isset($division) ? $division : ''; ?>" required>

                Subject:
                <select name="subject_id" required>
                    <option value="">-- Select Subject --</option>
                    <?php
                    $subjects = $conn->query("SELECT * FROM subjects");
                    if($subjects){
                        while($s = $subjects->fetch_assoc()) {
                            $selected = (isset($subject_id) && $subject_id == $s['subject_id']) ? "selected" : "";
                            echo "<option value='{$s['subject_id']}' $selected>{$s['subject_name']}</option>";
                        }
                    }
                    ?>
                </select>

                <input type="submit" value="Show Students">
            </form>

            <?php if($result && $result->num_rows > 0) { ?>
                <h3>Mark Attendance</h3>
                <form method="POST" action="save_attendance.php">
                    <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
                    <input type="hidden" name="faculty_id" value="<?php echo $_SESSION['faculty_id']; ?>">
                    <table>
                        <tr>
                            <th>Roll No</th>
                            <th>Name</th>
                            <th>Status</th>
                        </tr>
                        <?php while($row = $result->fetch_assoc()) { ?>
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
                    <br>
                    Date: <input type="date" name="date" required>
                    <input type="submit" value="Save Attendance">
                </form>
            <?php } elseif($_SERVER['REQUEST_METHOD'] == "POST") { ?>
                <p><b>No students found for this class.</b></p>
            <?php } ?>
        <?php
        } else {
            echo "<p>This is your faculty dashboard. You can take attendance, check leave requests, or update your profile using the sidebar.</p>";
        }
        ?>
    </div>
</body>
</html>

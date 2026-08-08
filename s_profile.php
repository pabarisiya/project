<?php
session_start();
include 'db.php';


if (!isset($_SESSION['student_id'])) {
    header("Location: s_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e0c3fc, #8ec5fc);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .profile-card {
            background: rgba(255,255,255,0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            width: 400px;
            text-align: left;
            animation: fadeIn 0.8s ease-in-out;
        }
        h2 { 
            text-align: center; 
            color: #4a148c; 
            margin-bottom: 20px;
        }
        p { 
            font-size: 15px; 
            margin: 8px 0; 
        }
        strong { 
            color: #004d40; 
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            background: linear-gradient(90deg, #ff6a00, #ee0979);
            color: white;
            padding: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }
        a:hover { 
            background: linear-gradient(90deg, #ee0979, #ff6a00); 
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <h2>Student Profile</h2>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($student['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($student['address']); ?></p>
        <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course_name']); ?></p>
        <p><strong>Semester:</strong> <?php echo htmlspecialchars($student['sem_name']); ?></p>
        <p><strong>Roll No:</strong> <?php echo htmlspecialchars($student['rollno']); ?></p>
        <p><strong>Division:</strong> <?php echo htmlspecialchars($student['div_name']); ?></p>
        
    </div>
</body>
</html>

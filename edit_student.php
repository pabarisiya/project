<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_students.php");
    exit;
}

$student_id = intval($_GET['id']);
$error = "";
$success = "";


$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student not found");
}


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = trim($_POST['name']);
    $rollno = trim($_POST['rollno']);
    $email = trim($_POST['email']);
    $course_name = trim($_POST['course_name']);
    $sem_name = trim($_POST['sem_name']);
    $div_name = trim($_POST['div_name']);
    $address = trim($_POST['address']);
    $password = trim($_POST['password']); 

    if (empty($name) || empty($rollno) || empty($email) || empty($course_name) || empty($sem_name) || empty($div_name)) {
        $error = "Please fill all required fields";
    } else {
        if (!empty($password)) {
            
            $stmt = $conn->prepare("UPDATE students 
                SET name=?, rollno=?, email=?, course_name=?, sem_name=?, div_name=?, address=?, password=? 
                WHERE student_id=?");
            $stmt->bind_param("sissssssi", $name, $rollno, $email, $course_name, $sem_name, $div_name, $address, $password, $student_id);
        } else {
            
            $stmt = $conn->prepare("UPDATE students 
                SET name=?, rollno=?, email=?, course_name=?, sem_name=?, div_name=?, address=? 
                WHERE student_id=?");
            $stmt->bind_param("sisssssi", $name, $rollno, $email, $course_name, $sem_name, $div_name, $address, $student_id);
        }

        if ($stmt->execute()) {
            $success = "Student updated successfully";
           
            $student['name'] = $name;
            $student['rollno'] = $rollno;
            $student['email'] = $email;
            $student['course_name'] = $course_name;
            $student['sem_name'] = $sem_name;
            $student['div_name'] = $div_name;
            $student['address'] = $address;
            if (!empty($password)) {
                $student['password'] = $password;
            }
        } else {
            $error = "Error updating student";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: #444;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        input:focus, textarea:focus {
            border-color: #6a11cb;
            outline: none;
            box-shadow: 0 0 6px rgba(106, 17, 203, 0.3);
        }
        textarea {
            resize: none;
            height: 80px;
        }
        input[type="submit"] {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: linear-gradient(135deg, #2575fc, #6a11cb);
            transform: scale(1.02);
        }
        .error {
            background: #ffe5e5;
            color: #d93025;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        .success {
            background: #e6ffed;
            color: #137333;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Student</h2>

    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>

    <form method="POST">
        <label>Name*</label>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>

        <label>Roll No*</label>
        <input type="number" name="rollno" value="<?= htmlspecialchars($student['rollno']) ?>" required>

        <label>Email*</label>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>

        <label>Course Name*</label>
        <input type="text" name="course_name" value="<?= htmlspecialchars($student['course_name']) ?>" required>

        <label>Semester*</label>
        <input type="text" name="sem_name" value="<?= htmlspecialchars($student['sem_name']) ?>" required>

        <label>Division*</label>
        <input type="text" name="div_name" value="<?= htmlspecialchars($student['div_name']) ?>" required>

        <label>Address</label>
        <textarea name="address"><?= htmlspecialchars($student['address']) ?></textarea>

        <label>Password (leave blank to keep current)</label>
        <input type="text" name="password" value="<?= htmlspecialchars($student['password']) ?>">

        <input type="submit" value="Update Student">
    </form>
</div>

</body>
</html>

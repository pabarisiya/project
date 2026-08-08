<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: faculty_list.php");
    exit;
}

$faculty_id = intval($_GET['id']);
$error = "";
$success = "";


$stmt = $conn->prepare("SELECT * FROM faculty WHERE faculty_id = ?");
$stmt->bind_param("i", $faculty_id);
$stmt->execute();
$result = $stmt->get_result();
$faculty = $result->fetch_assoc();
$stmt->close();

if (!$faculty) {
    die("Faculty not found");
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $course_name = trim($_POST['course_name']);
    $sem_name = trim($_POST['sem_name']);
    $address = trim($_POST['address']);
    $password = trim($_POST['password']); // Optional

    if (empty($name) || empty($email) || empty($subject) || empty($course_name) || empty($sem_name)) {
        $error = "Please fill all required fields";
    } else {
        if (!empty($password)) {
            
            $stmt = $conn->prepare("UPDATE faculty 
                SET name=?, email=?, subject=?, course_name=?, sem_name=?, address=?, password=? 
                WHERE faculty_id=?");
            $stmt->bind_param("sssssssi", $name, $email, $subject, $course_name, $sem_name, $address, $password, $faculty_id);
        } else {
            
            $stmt = $conn->prepare("UPDATE faculty 
                SET name=?, email=?, subject=?, course_name=?, sem_name=?, address=? 
                WHERE faculty_id=?");
            $stmt->bind_param("ssssssi", $name, $email, $subject, $course_name, $sem_name, $address, $faculty_id);
        }

        if ($stmt->execute()) {
            $success = "Faculty updated successfully";
            
            $faculty['name'] = $name;
            $faculty['email'] = $email;
            $faculty['subject'] = $subject;
            $faculty['course_name'] = $course_name;
            $faculty['sem_name'] = $sem_name;
            $faculty['address'] = $address;
            if (!empty($password)) {
                $faculty['password'] = $password;
            }
        } else {
            $error = "Error updating faculty";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Faculty</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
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
            font-weight: 600;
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
            border-color: #ff7e5f;
            outline: none;
            box-shadow: 0 0 6px rgba(255, 126, 95, 0.3);
        }
        textarea {
            resize: none;
            height: 80px;
        }
        input[type="submit"] {
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
            border-radius: 8px;
            padding: 12px;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: linear-gradient(135deg, #feb47b, #ff7e5f);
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
    <h2>Edit Faculty</h2>

    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>

    <form method="POST">
        <label>Name*</label>
        <input type="text" name="name" value="<?= htmlspecialchars($faculty['name']) ?>" required>

        <label>Email*</label>
        <input type="email" name="email" value="<?= htmlspecialchars($faculty['email']) ?>" required>

        <label>Subject*</label>
        <input type="text" name="subject" value="<?= htmlspecialchars($faculty['subject']) ?>" required>

        <label>Course Name*</label>
        <input type="text" name="course_name" value="<?= htmlspecialchars($faculty['course_name']) ?>" required>

        <label>Semester*</label>
        <input type="text" name="sem_name" value="<?= htmlspecialchars($faculty['sem_name']) ?>" required>

        <label>Address</label>
        <textarea name="address"><?= htmlspecialchars($faculty['address']) ?></textarea>

        <label>Password (leave blank to keep current)</label>
        <input type="text" name="password" value="<?= htmlspecialchars($faculty['password']) ?>">

        <input type="submit" value="Update Faculty">
    </form>
</div>

</body>
</html>

<?php
include 'db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $rollno = trim($_POST['rollno']);
    $email = trim($_POST['email']);
    $Address = trim($_POST['Address']);
    $course_name = trim($_POST['course_name']);
    $sem_name = trim($_POST['sem_name']);
    $div_name = trim($_POST['div_name']);
    $password = trim($_POST['password']);

    if (!empty($name) && !empty($email) && !empty($password)) {
        $hashedPassword = $password; // ⚠️ Use password_hash in production

        $stmt = $conn->prepare("INSERT INTO students (name, rollno, email, Address, course_name, sem_name, div_name, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $name, $rollno, $email, $Address, $course_name, $sem_name, $div_name, $hashedPassword);

        if ($stmt->execute()) {
            $success = "Student registered successfully!";
        } else {
            $error = "Email already exists or invalid: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Registration</title>
<style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #74ebd5, #acb6e5);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.15);
            padding: 40px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        h2 {
            margin-bottom: 20px;
            color: #004d40;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        input:focus {
            background: white;
            box-shadow: 0 0 8px rgba(0, 137, 123, 0.6);
        }

        input[type="submit"] {
            background: linear-gradient(90deg, #00897b, #43cea2);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            width: 100%;
            margin-top: 10px;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: linear-gradient(90deg, #43cea2, #00897b);
            transform: translateY(-2px);
        }

        p {
            margin-top: 15px;
            font-size: 14px;
        }

        p a {
            color: #004d40;
            text-decoration: none;
            font-weight: bold;
        }

        p a:hover {
            text-decoration: underline;
        }

        .success {
            background: rgba(76, 175, 80, 0.2);
            padding: 10px;
            border-radius: 6px;
            color: green;
            font-weight: bold;
        }

        .error {
            background: rgba(244, 67, 54, 0.2);
            padding: 10px;
            border-radius: 6px;
            color: red;
            font-weight: bold;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>

</head>
<body>
    <div class="form-container">
        <h2>Student Registration</h2>

        <?php if ($success): ?><p class="success"><?php echo $success; ?></p><?php endif; ?>
        <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>

        <form method="post" action="">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="rollno" placeholder="Roll Number" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="Address" placeholder="Address" required>
            <input type="text" name="course_name" placeholder="Course Name" required>
            <input type="text" name="sem_name" placeholder="Semester Name" required>
            <input type="text" name="div_name" placeholder="Division Name" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Register">
            <p>Already have an account? <a href="s_login.php">Login</a></p>
        </form>
    </div>
</body>
</html>

<?php
session_start();
include 'db.php'; 


if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$success = "";
$error = "";


$stmt = $conn->prepare("SELECT name, email FROM students WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $leave_from = $_POST['leave_from'];
    $leave_to   = $_POST['leave_to'];
    $reason     = trim($_POST['reason']);
    $status     = "Pending";

    $stmt = $conn->prepare("INSERT INTO student_leave (student_id, name, email, Leave_from, Leave_to, reason, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("issssss", $student_id, $name, $email, $leave_from, $leave_to, $reason, $status);
        if ($stmt->execute()) {
            $success = "Leave application submitted successfully!";
        } else {
            $error = "Error submitting leave: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "SQL prepare failed: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Apply Leave</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
   <style>
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    
    .card {
        background: #ffffffee;
        border-radius: 20px;
        padding: 40px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        backdrop-filter: blur(15px);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    header {
        text-align: center;
        font-size: 24px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 30px;
        text-shadow: 1px 1px 5px rgba(0,0,0,0.2);
    }

    h2 {
        text-align: center;
        font-size: 22px;
        color: #333;
        margin-bottom: 25px;
    }

    label {
        font-weight: 600;
        margin-bottom: 5px;
        display: block;
        color: #444;
    }

    .input-group {
        position: relative;
        margin-bottom: 20px;
    }

    .input-group i {
        position: absolute;
        top: 12px;
        left: 12px;
        color: #6a11cb;
    }

    input, textarea {
        width: 100%;
        padding: 12px 12px 12px 40px;
        border: 1px solid #ccc;
        border-radius: 10px;
        font-size: 14px;
        outline: none;
        transition: border 0.3s, box-shadow 0.3s;
    }

    input:focus, textarea:focus {
        border-color: #6a11cb;
        box-shadow: 0 0 8px rgba(106,17,203,0.3);
    }

    textarea {
        height: 100px;
        resize: none;
    }

    button {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        font-weight: 600;
        color: #fff;
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
    }

    button:hover {
        background: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
        transform: translateY(-2px);
    }

    .message {
        text-align: center;
        font-weight: 500;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    @media (max-width: 480px) {
        .card {
            padding: 25px;
        }
        input, textarea, button {
            padding-left: 40px;
        }
    }
</style>
</head>
<body>

<header><i class="fa-solid fa-calendar-check"></i> Leave Application</header>

<div class="container">
    <div class="card">
        <h2>Apply for Leave</h2>
        <?php if ($success) echo "<div class='message success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='message error'>$error</div>"; ?>

        <form method="POST">
            <label>Name:</label>
            <div class="input-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" readonly>
            </div>

            <label>Email:</label>
            <div class="input-group">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
            </div>

            <label>From:</label>
            <div class="input-group">
                <i class="fa-solid fa-calendar-day"></i>
                <input type="date" name="leave_from" required>
            </div>

            <label>To:</label>
            <div class="input-group">
                <i class="fa-solid fa-calendar-day"></i>
                <input type="date" name="leave_to" required>
            </div>

            <label>Reason:</label>
            <div class="input-group">
                <i class="fa-solid fa-pen"></i>
                <textarea name="reason" placeholder="State the reason for leave" required></textarea>
            </div>

            <button type="submit"><i class="fa-solid fa-paper-plane"></i> Submit</button>
        </form>
    </div>
</div>

</body>
</html>

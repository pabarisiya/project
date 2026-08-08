<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT admin_id, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if ($password === $row['password']) { // Plain text check; for production use password_verify()
            $_SESSION['admin_id'] = $row['admin_id'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "❌ Invalid password";
        }
    } else {
        $error = "❌ Username not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #74ebd5, #acb6e5); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: rgba(255,255,255,0.15); padding: 40px; border-radius: 15px; backdrop-filter: blur(10px); box-shadow: 0 8px 25px rgba(0,0,0,0.2); width: 350px; text-align: center; animation: fadeIn 0.8s ease-in-out; }
        h2 { margin-bottom: 20px; color: #004d40; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin: 8px 0; border: none; border-radius: 8px; background: rgba(255,255,255,0.8); font-size: 14px; outline: none; transition: all 0.3s ease; }
        input:focus { background: white; box-shadow: 0 0 8px rgba(0,137,123,0.6); }
        input[type="submit"] { background: linear-gradient(90deg, #00897b, #43cea2); color: white; padding: 12px; border: none; border-radius: 8px; cursor: pointer; font-size: 15px; width: 100%; margin-top: 10px; transition: 0.3s; }
        input[type="submit"]:hover { background: linear-gradient(90deg, #43cea2, #00897b); transform: translateY(-2px); }
        .error { background: rgba(244, 67, 54, 0.2); padding: 10px; border-radius: 6px; color: red; font-weight: bold; margin-bottom: 10px; }
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Admin Login</h2>
        <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
body { font-family: "Segoe UI", sans-serif; background-color: #f8fafc; display: flex; min-height: 100vh; color: #2c3e50; }
.sidebar { width: 250px; background: linear-gradient(180deg, #2c3e50, #34495e); color: #fff; height: 100vh; padding: 25px 15px; position: fixed; top: 0; left: 0; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1); }
.sidebar h2 { text-align: center; font-size: 22px; margin-bottom: 35px; letter-spacing: 1px; color: #f1c40f; }
.nav-links { flex: 1; }
.nav-link { display: block; color: #ecf0f1; text-decoration: none; padding: 12px 15px; margin: 8px 0; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; }
.nav-link:hover { background-color: #1abc9c; color: #fff; transform: translateX(4px); }
.logout-link { background-color: #e74c3c; text-align: center; }
.logout-link:hover { background-color: #c0392b; }
.main-content { margin-left: 270px; padding: 40px; flex: 1; background: #fdfdfd; border-left: 1px solid #e0e0e0; animation: fadeIn 0.8s ease-in-out; }
.main-content h1 { font-size: 28px; color: #2c3e50; margin-bottom: 10px; }
.main-content p { font-size: 16px; color: #555; line-height: 1.6; }
.btn { display: inline-block; margin-top: 20px; padding: 12px 20px; background: linear-gradient(90deg, #3498db, #2980b9); color: #fff; text-decoration: none; border-radius: 8px; font-weight: 500; transition: 0.3s ease; }
.btn:hover { background: linear-gradient(90deg, #2980b9, #3498db); transform: translateY(-2px); }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
@media (max-width: 768px) { .sidebar { position: relative; width: 100%; height: auto; flex-direction: row; align-items: center; justify-content: space-around; } .main-content { margin-left: 0; padding: 20px; } }
</style>
</head>
<body>

<div class="sidebar">
    <div>
        <h2>📚 Admin Panel</h2>
        <div class="nav-links">
            <a class="nav-link" href="admin_dashboard.php">🏠 <span>Dashboard</span></a>
            <a class="nav-link" href="f_dashboard.php?page=attendance">🗓️ <span>Take Attendance</span></a>
            <a class="nav-link" href="check_leave.php">📅 <span>Check Leave</span></a>
            <a class="nav-link" href="manage_faculty.php">👩‍🏫 <span>Manage Faculty</span></a>
            <a class="nav-link" href="manage_students.php">🎓 <span>Manage Students</span></a>
            <a class="nav-link" href="admin_profile.php">👤 <span>Profile</span></a>
        </div>
    </div>
    <a class="nav-link logout-link" href="admin_logout.php">📕 <span>Logout</span></a>
</div>

<div class="main-content">
    <h1>Welcome, Admin 👋</h1>
    <p>This is your admin dashboard. From here, you can manage faculty, students, take attendance, and review leave applications. Use the navigation on the left to access various features.</p>
</div>

</body>
</html>

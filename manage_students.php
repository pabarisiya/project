<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student List</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fa;
            margin: 0;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        table {
            width: 95%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        table th, table td {
            padding: 12px 15px;
            text-align: center;
        }

        table th {
            background: #2c3e50;
            color: white;
        }

        table tr:nth-child(even) {
            background: #f2f2f2;
        }

        table tr:hover {
            background: #eaf2f8;
        }

        a.action-btn {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 14px;
            margin: 0 3px;
            transition: background 0.3s;
        }

        .edit-btn {
            background: #27ae60;
            color: white;
        }

        .edit-btn:hover {
            background: #219150;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
        }

        .delete-btn:hover {
            background: #c0392b;
        }

        .add-btn {
            display: block;
            width: fit-content;
            margin: 20px auto;
            padding: 10px 18px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }

        .add-btn:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

    <h2>📋 Student List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Roll No</th>
            <th>Email</th>
            <th>Course</th>
            <th>Semester</th>
            <th>Division</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['student_id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['rollno'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['course_name'] ?></td>
                <td><?= $row['sem_name'] ?></td>
                <td><?= $row['div_name'] ?></td>
                <td><?= $row['address'] ?? '-' ?></td>
                <td>
                    <a class="action-btn edit-btn" href="edit_student.php?id=<?= $row['student_id'] ?>">✏️ Edit</a>
                    <a class="action-btn delete-btn" href="delete_student.php?id=<?= $row['student_id'] ?>" onclick="return confirm('Are you sure you want to delete this student?');">🗑️ Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <a class="add-btn" href="s_register.php">➕ Add Student</a>

</body>
</html>

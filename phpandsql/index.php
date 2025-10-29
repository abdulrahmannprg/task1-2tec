<?php
session_start();
require_once 'class/DBController.php';
require_once 'class/Student.php';
require_once 'class/Attendance.php';

// التأكد من أن المستخدم قد سجل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');  // إذا لم يكن قد سجل الدخول، إعادة التوجيه إلى صفحة تسجيل الدخول
    exit();
}

// الحصول على جميع الطلاب
$student = new Student();
$students = $student->getAllStudents();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>
    <style>
        /* تصميم بسيط */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px 0;
        }
        h2 {
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<header>
    <h2>Welcome to Students List</h2>
</header>

<!-- عرض قائمة الطلاب -->
<h3>Students List</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Roll Number</th>
        <th>Class</th>
        <th>Actions</th>
    </tr>

    <?php
    if ($students) {
        foreach ($students as $student) {
            echo "<tr>";
            echo "<td>" . $student['id'] . "</td>";
            echo "<td>" . $student['name'] . "</td>";
            echo "<td>" . $student['roll_number'] . "</td>";
            echo "<td>" . $student['class'] . "</td>";
            echo "<td><a href='web/attendance.php?student_id=" . $student['id'] . "'><button>View Attendance</button></a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No students found</td></tr>";
    }
    ?>
</table>

<!-- إضافة طالب جديد -->
<a href="web/student-add.php"><button>Add New Student</button></a>

<!-- العودة إلى قائمة الحضور -->
<a href="web/attendance.php"><button>Back to Attendance</button></a>

</body>
</html>

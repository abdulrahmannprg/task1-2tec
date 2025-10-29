<?php
session_start();
require_once '../class/DBController.php';
require_once '../class/Attendance.php';
require_once '../class/Student.php';
require_once '../web/header.php';  // تأكد من المسار الصحيح لـ header.php

// التأكد من أن المستخدم قد سجل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');  // إذا لم يكن قد سجل الدخول، إعادة التوجيه إلى صفحة تسجيل الدخول
    exit();
}

// التأكد من أن المستخدم لديه صلاحيات الإدارة
if ($_SESSION['role'] != 'admin') {
    header('Location: unauthorized.php');  // إذا لم يكن Admin، قم بتحويله إلى صفحة غير مصرح له بها
    exit();
}

$attendance = new Attendance();
$student = new Student();

// جلب جميع بيانات الحضور من قاعدة البيانات
$attendances = $attendance->getAllAttendance();

// إذا تم إرسال النموذج لإضافة الحضور
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $attendance_date = $_POST['attendance_date'];
    $student_id = $_POST['student_id'];
    $present = isset($_POST['present']) ? 1 : 0;
    $absent = isset($_POST['absent']) ? 1 : 0;

    // إضافة الحضور إلى قاعدة البيانات
    $attendance->addAttendance($attendance_date, $student_id, $present, $absent);
    header('Location: attendance.php');  // إعادة التوجيه بعد إضافة الحضور
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management</title>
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

        select {
            padding: 5px;
        }
    </style>
</head>
<body>

<header>
    <h2>Attendance Management</h2>
</header>

<!-- عرض بيانات الحضور -->
<h3>Attendance List</h3>
<table>
    <tr>
        <th>Attendance Date</th>
        <th>Student Name</th>
        <th>Roll Number</th>
        <th>Present</th>
        <th>Absent</th>
    </tr>

    <?php
    // عرض قائمة الحضور
    if ($attendances) {
        foreach ($attendances as $attendance) {
            echo "<tr>";
            echo "<td>" . $attendance['attendance_date'] . "</td>";
            echo "<td>" . $attendance['student_name'] . "</td>";
            echo "<td>" . $attendance['roll_number'] . "</td>";
            echo "<td>" . ($attendance['present'] ? 'Yes' : 'No') . "</td>";
            echo "<td>" . ($attendance['absent'] ? 'Yes' : 'No') . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No attendance data found</td></tr>";
    }
    ?>
</table>

<!-- عرض جدول الطلاب -->
<h3>Students List</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Roll Number</th>
        <th>Class</th>
    </tr>

    <?php
    // عرض الطلاب
    $students = $student->getAllStudents();
    if ($students) {
        foreach ($students as $student) {
            echo "<tr>";
            echo "<td>" . $student['id'] . "</td>";
            echo "<td>" . $student['name'] . "</td>";
            echo "<td>" . $student['roll_number'] . "</td>";
            echo "<td>" . $student['class'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No students found</td></tr>";
    }
    ?>
</table>

<!-- نموذج إضافة الحضور -->
<h3>Add Attendance</h3>
<form method="POST" action="attendance.php">
    <label for="attendance_date">Attendance Date:</label><br>
    <input type="date" name="attendance_date" required><br><br>
    
    <label for="student_id">Student:</label><br>
    <select name="student_id" required>
        <?php
        // عرض الطلاب في القائمة المنسدلة
        foreach ($students as $student) {
            echo "<option value='" . $student['id'] . "'>" . $student['name'] . "</option>";
        }
        ?>
    </select><br><br>

    <label for="present">Present:</label>
    <input type="checkbox" name="present"><br><br>

    <label for="absent">Absent:</label>
    <input type="checkbox" name="absent"><br><br>

    <button type="submit" name="add">Add Attendance</button>
</form>

<!-- العودة إلى قائمة الطلاب -->
<a href="index.php"><button>Back to Students List</button></a>

</body>
</html>

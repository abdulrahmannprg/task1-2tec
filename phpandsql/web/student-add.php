<?php
session_start();
require_once '../class/DBController.php';
require_once '../class/Student.php';

// التأكد من أن المستخدم قد سجل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');  // إذا لم يكن قد سجل الدخول، إعادة التوجيه إلى صفحة تسجيل الدخول
    exit();
}

require_once '../web/header.php';  // المسار الصحيح للوصول إلى header.php في المجلد web

// إذا تم إرسال النموذج لإضافة طالب جديد
if (isset($_POST['add_student'])) {
    // الحصول على بيانات الطالب من النموذج
    $name = $_POST['name'];
    $roll_number = $_POST['roll_number'];
    $dob = $_POST['dob'];  // الحصول على تاريخ الميلاد من النموذج
    $class = $_POST['class'];

    // إنشاء كائن من فئة Student
    $student = new Student();
    
    // إدخال بيانات الطالب في قاعدة البيانات
    $student_id = $student->addStudent($name, $roll_number, $dob, $class);  // تمرير جميع المعطيات الأربعة
    
    // إذا تم إضافة الطالب بنجاح، إعادة التوجيه إلى صفحة قائمة الطلاب
    if ($student_id) {
        header('Location: ../index.php');  // إعادة التوجيه إلى قائمة الطلاب بعد إضافة الطالب
    } else {
        echo "There was an error adding the student.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
</head>
<body>

<header>
    <h2>Add New Student</h2>
</header>

<!-- نموذج إضافة طالب جديد -->
<form action="student-add.php" method="POST">
    <label for="name">Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label for="roll_number">Roll Number:</label><br>
    <input type="text" name="roll_number" required><br><br>

    <label for="dob">Date of Birth:</label><br>
    <input type="date" name="dob" required><br><br>

    <label for="class">Class:</label><br>
    <input type="text" name="class" required><br><br>

    <button type="submit" name="add_student">Add Student</button>
</form>

<!-- العودة إلى قائمة الطلاب -->
<a href="../index.php"><button>Back to Students List</button></a>

</body>
</html>

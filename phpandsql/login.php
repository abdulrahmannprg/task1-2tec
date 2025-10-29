<?php
session_start();
require_once 'class/DBController.php';
require_once 'class/User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = new User();
    $loggedInUser = $user->login($username, $password);

    if ($loggedInUser) {
        // إذا كانت بيانات الدخول صحيحة
        $_SESSION['user_id'] = $loggedInUser['id'];  // تخزين ID المستخدم في الجلسة
        $_SESSION['role'] = $loggedInUser['role'];    // تخزين دور المستخدم في الجلسة
        header('Location: index.php');  // إعادة التوجيه إلى الصفحة الرئيسية بعد تسجيل الدخول
    } else {
        $error = "Invalid credentials!";  // رسالة خطأ إذا كانت البيانات غير صحيحة
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php if (isset($error)) { echo "<p style='color: red;'>$error</p>"; } ?>
    <form method="POST" action="login.php">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>

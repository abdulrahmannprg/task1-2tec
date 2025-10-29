<?php
class User {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new DBController();  // استخدام كائن DBController
        $this->conn = $this->db->connectDB();  // تهيئة الاتصال بقاعدة البيانات
    }

    // دالة تسجيل الدخول
    public function login($username, $password) {
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($query);  // التأكد من وجود الاتصال هنا
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            // مقارنة كلمة المرور النصية المدخلة مع كلمة المرور المخزنة
            if ($password === $user['password']) {
                return $user; // إذا كانت كلمة المرور صحيحة
            }
        }
        return false; // العودة بـ false إذا كانت البيانات غير صحيحة
    }
}
?>

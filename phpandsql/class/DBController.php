<?php
class DBController {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database = "my_database";
    public $conn;

    // الاتصال بقاعدة البيانات
    function __construct() {
        $this->conn = $this->connectDB();
    }

    // إنشاء الاتصال بقاعدة البيانات
    function connectDB() {
        $conn = new mysqli($this->host, $this->user, $this->password, $this->database);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);  // إذا فشل الاتصال
        }

        return $conn;  // إرجاع الاتصال
    }

    // استعلام قاعدة البيانات باستخدام المعاملات
    function runQuery($query, $param_type = '', $param_value_array = []) {
        if ($this->conn != null) {
            $sql = $this->conn->prepare($query);  // التحضير للاستعلام

            // إذا كانت أنواع المعاملات غير فارغة، نقوم بربط المعاملات
            if (!empty($param_type)) {
                $this->bindQueryParams($sql, $param_type, $param_value_array);  // ربط المعاملات
            }

            $sql->execute();  // تنفيذ الاستعلام
            $result = $sql->get_result();  // جلب النتيجة

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $resultset[] = $row;
                }
            }

            if (!empty($resultset)) {
                return $resultset;  // إرجاع النتيجة
            }
        } else {
            die("Database connection failed!");  // إذا فشل الاتصال
        }
    }

    // ربط المعاملات مع الاستعلام
    function bindQueryParams($sql, $param_type, $param_value_array) {
        $param_value_reference[] = & $param_type;
        for ($i = 0; $i < count($param_value_array); $i++) {
            $param_value_reference[] = & $param_value_array[$i];
        }
        call_user_func_array(array($sql, 'bind_param'), $param_value_reference);  // ربط المعاملات
    }

    // دالة لإدخال بيانات جديدة
    function insert($query, $param_type, $param_value_array) {
        if ($this->conn != null) {
            $sql = $this->conn->prepare($query);  // التحضير لاستعلام الإضافة
            $this->bindQueryParams($sql, $param_type, $param_value_array);  // ربط المعاملات
            $sql->execute();  // تنفيذ الاستعلام
            $insertId = $sql->insert_id;  // الحصول على المعرف المدخل
            return $insertId;
        } else {
            die("Database connection failed!");
        }
    }
}
?>

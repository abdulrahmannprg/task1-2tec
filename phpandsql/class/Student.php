<?php
class Student {
    private $db;

    // إنشاء الاتصال بقاعدة البيانات
    public function __construct() {
        $this->db = new DBController();  // استخدام كائن DBController
    }

    // جلب جميع الطلاب
    public function getAllStudents() {
        $query = "SELECT * FROM tbl_student";  // استعلام SQL للحصول على جميع الطلاب
        return $this->db->runQuery($query, "", []);  // استخدام runQuery بدلاً من runBaseQuery
    }

    // جلب بيانات طالب حسب المعرف
    public function getStudentById($id) {
        $query = "SELECT * FROM tbl_student WHERE id = ?";
        $param_type = "i";  // نوع المعاملات (integer)
        $param_value_array = [$id];
        return $this->db->runQuery($query, $param_type, $param_value_array);
    }

    // إضافة طالب جديد
    public function addStudent($name, $roll_number, $dob, $class) {
        $query = "INSERT INTO tbl_student (name, roll_number, dob, class) VALUES (?, ?, ?, ?)";
        $param_type = "ssss";  // أنواع المعاملات (string, string, string, string)
        $param_value_array = [$name, $roll_number, $dob, $class];
        return $this->db->insert($query, $param_type, $param_value_array);
    }

    // تعديل بيانات طالب
    public function editStudent($name, $roll_number, $dob, $class, $id) {
        $query = "UPDATE tbl_student SET name = ?, roll_number = ?, dob = ?, class = ? WHERE id = ?";
        $param_type = "ssssi";  // أنواع المعاملات (string, string, string, string, integer)
        $param_value_array = [$name, $roll_number, $dob, $class, $id];
        $this->db->update($query, $param_type, $param_value_array);
    }

    // حذف طالب
    public function deleteStudent($id) {
        $query = "DELETE FROM tbl_student WHERE id = ?";
        $param_type = "i";  // نوع المعاملات (integer)
        $param_value_array = [$id];
        $this->db->runQuery($query, $param_type, $param_value_array);
    }
}
?>

<?php
class Attendance {
    private $db;

    // إنشاء الاتصال بقاعدة البيانات
    public function __construct() {
        $this->db = new DBController();  // استخدام كائن DBController للاتصال بقاعدة البيانات
    }

    // إضافة الحضور إلى قاعدة البيانات
    public function addAttendance($attendance_date, $student_id, $present, $absent) {
        // استعلام SQL لإضافة بيانات الحضور
        $query = "INSERT INTO tbl_attendance (attendance_date, student_id, present, absent) 
                  VALUES (?, ?, ?, ?)";
        
        // إعداد الاستعلام
        $params = array($attendance_date, $student_id, $present, $absent);
        $this->db->runQuery($query, "ssii", $params);  // تنفيذ الاستعلام مع تمرير المعلمات
    }

    // جلب جميع بيانات الحضور
    public function getAllAttendance() {
        // استعلام SQL للحصول على جميع الحضور
        $query = "SELECT a.attendance_date, s.name AS student_name, s.roll_number, a.present, a.absent
                  FROM tbl_attendance a
                  JOIN tbl_student s ON a.student_id = s.id";
        
        // تنفيذ الاستعلام وجلب البيانات
        return $this->db->runQuery($query, "", []);
    }

    // جلب الحضور حسب التاريخ
    public function getAttendanceByDate($attendance_date) {
        // استعلام SQL للحصول على الحضور حسب التاريخ
        $query = "SELECT a.attendance_date, s.name AS student_name, s.roll_number, a.present, a.absent
                  FROM tbl_attendance a
                  JOIN tbl_student s ON a.student_id = s.id
                  WHERE a.attendance_date = ?";
        
        // تنفيذ الاستعلام مع تمرير التاريخ
        $params = array($attendance_date);
        return $this->db->runQuery($query, "s", $params);
    }

    // حذف الحضور حسب التاريخ
    public function deleteAttendanceByDate($attendance_date) {
        // استعلام SQL لحذف الحضور حسب التاريخ
        $query = "DELETE FROM tbl_attendance WHERE attendance_date = ?";
        
        // تنفيذ الاستعلام
        $params = array($attendance_date);
        $this->db->runQuery($query, "s", $params);
    }
}
?>

<?php
// بدء الجلسة فقط إذا لم تكن قد بدأت بالفعل
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// إعدادات الاتصال بقاعدة البيانات
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'simple_tasks_db');

// محاولة الاتصال بقاعدة البيانات
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// التحقق من الاتصال
if($conn === false){
    die("خطأ في الاتصال: " . mysqli_connect_error());
}

// تعيين الترميز إلى UTF-8 للدعم العربي
mysqli_set_charset($conn, "utf8");

// التحقق من تسجيل الدخول
function checkLogin() {
    if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
        header("location: login.php");
        exit;
    }
}

// دالة تسجيل الدخول المبسطة
function login($username, $password) {
    global $conn;
    
    // استخدام كلمة مرور بسيطة للتحقق
    if($username === "admin" && $password === "admin123"){
        $_SESSION["loggedin"] = true;
        $_SESSION["id"] = 1;
        $_SESSION["username"] = $username;
        return true;
    } else {
        return false;
    }
}

// دالة للحصول على إحصائيات النظام
function getSystemStats() {
    global $conn;
    
    $stats = array();
    
    // عدد المهام
    $sql = "SELECT COUNT(*) as total FROM tasks";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $stats['total_tasks'] = $row['total'];
    
    // المهام المكتملة
    $sql = "SELECT COUNT(*) as total FROM tasks WHERE status = 'completed'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $stats['completed_tasks'] = $row['total'];
    
    // المهام العاجلة
    $sql = "SELECT COUNT(*) as total FROM tasks WHERE priority = 'high' AND status != 'completed'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $stats['urgent_tasks'] = $row['total'];
    
    // المهام المتأخرة
    $sql = "SELECT COUNT(*) as total FROM tasks WHERE due_date < CURDATE() AND status != 'completed'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $stats['overdue_tasks'] = $row['total'];
    
    return $stats;
}
?>
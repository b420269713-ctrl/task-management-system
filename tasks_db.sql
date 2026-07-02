-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS simple_tasks_db;
USE simple_tasks_db;

-- جدول المهام
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    due_date DATE,
    assigned_to VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- إضافة بعض المهام الافتراضية
INSERT INTO tasks (title, description, status, priority, due_date, assigned_to) VALUES
('تصميم واجهة المستخدم', 'تصميم واجهة مستخدم جذابة وسهلة الاستخدام لنظام إدارة المهام', 'in_progress', 'high', '2023-12-15', 'أحمد'),
('تطوير وحدة التسجيل', 'برمجة نظام تسجيل الدخول والخروج للمستخدمين', 'pending', 'high', '2023-12-10', 'محمد'),
('كتابة التوثيق', 'إعداد دليل المستخدم والتوثيق التقني للنظام', 'pending', 'medium', '2023-12-20', 'فاطمة'),
('اختبار النظام', 'إجراء اختبارات شاملة على جميع وظائف النظام', 'pending', 'medium', '2023-12-25', 'خالد'),
('نشر النظام على السيرفر', 'رفع ملفات النظام على سيرفر الإنتاج وإعداد القواعد', 'completed', 'low', '2023-11-30', 'علي');
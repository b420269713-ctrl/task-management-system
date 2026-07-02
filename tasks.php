<?php
include "config.php";
checkLogin();

// معالجة عمليات الحذف
if(isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sql = "DELETE FROM tasks WHERE id = $id";
    if(mysqli_query($conn, $sql)) {
        header("Location: tasks.php?message=تم حذف المهمة بنجاح");
        exit();
    }
}

// معالجة تغيير حالة المهمة
if(isset($_GET['update_status'])) {
    $id = $_GET['id'];
    $status = $_GET['update_status'];
    $sql = "UPDATE tasks SET status = '$status' WHERE id = $id";
    if(mysqli_query($conn, $sql)) {
        header("Location: tasks.php?message=تم تحديث حالة المهمة بنجاح");
        exit();
    }
}

// جلب جميع المهام
$sql = "SELECT * FROM tasks ORDER BY 
        CASE priority 
            WHEN 'high' THEN 1 
            WHEN 'medium' THEN 2 
            WHEN 'low' THEN 3 
        END, due_date ASC";
$result = mysqli_query($conn, $sql);
$tasks = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المهام - نظام إدارة المهام المبسط</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2A9D8F;
            --secondary: #264653;
            --success: #E9C46A;
            --info: #F4A261;
            --warning: #E76F51;
            --light: #f8f9fa;
            --dark: #212529;
            --background: #f0f2f5;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Tajawal', sans-serif;
        }

        body {
            background-color: var(--background);
            color: #333;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* الشريط العلوي */
        .topbar {
            background-color: white;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--card-shadow);
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-info .avatar {
            width: 40px;
            height: 40px;
            background-color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-left: 10px;
            font-weight: bold;
        }

        .logout-btn {
            background-color: var(--warning);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background-color: #d45a3c;
            transform: translateY(-2px);
        }

        .logout-btn i {
            margin-left: 5px;
        }

        /* القائمة */
        .nav {
            display: flex;
            background: white;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .nav a {
            padding: 1rem 1.5rem;
            text-decoration: none;
            color: #495057;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }

        .nav a:hover, .nav a.active {
            background-color: var(--primary);
            color: white;
        }

        .nav a i {
            margin-left: 8px;
        }

        /* رأس الصفحة */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .page-title {
            font-size: 1.8rem;
            color: var(--dark);
            display: flex;
            align-items: center;
        }

        .page-title i {
            margin-left: 10px;
            color: var(--primary);
        }

        .btn {
            padding: 0.7rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s;
            font-weight: 500;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary);
            transform: translateY(-2px);
        }

        .btn i {
            margin-left: 5px;
        }

        /* الجدول */
        .table-container {
            background-color: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            margin-bottom: 1.5rem;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: right;
            border-bottom: 1px solid #eee;
        }

        th {
            font-weight: 600;
            color: #495057;
            background-color: #f8f9fa;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .badge {
            padding: 0.35rem 0.65rem;
            border-radius: 50rem;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .badge-success {
            background-color: rgba(233, 196, 106, 0.15);
            color: #E9C46A;
        }

        .badge-danger {
            background-color: rgba(231, 111, 81, 0.15);
            color: #E76F51;
        }

        .badge-warning {
            background-color: rgba(244, 162, 97, 0.15);
            color: #F4A261;
        }

        .badge-info {
            background-color: rgba(42, 157, 143, 0.15);
            color: #2A9D8F;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.4rem 0.7rem;
            font-size: 0.8rem;
            border-radius: 6px;
        }

        .btn-info {
            background-color: var(--primary);
            color: white;
        }

        .btn-info:hover {
            background-color: #23867b;
        }

        .btn-warning {
            background-color: var(--info);
            color: white;
        }

        .btn-warning:hover {
            background-color: #e6914d;
        }

        .btn-danger {
            background-color: var(--warning);
            color: white;
        }

        .btn-danger:hover {
            background-color: #d45a3c;
        }

        /* نموذج الإضافة */
        .form-container {
            background-color: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #444;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(42, 157, 143, 0.1);
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -10px;
            margin-left: -10px;
        }

        .form-col {
            flex: 1 0 0%;
            padding: 0 10px;
        }

        select.form-control {
            height: 45px;
        }

        /* التجاوب مع الشاشات المختلفة */
        @media (max-width: 768px) {
            .form-col {
                flex: 0 0 100%;
                margin-bottom: 1rem;
            }
            
            .form-row {
                margin-bottom: -1rem;
            }
            
            .action-buttons {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- الشريط العلوي -->
        <div class="topbar">
            <div class="user-info">
                <div class="avatar"><?php echo substr($_SESSION["username"], 0, 1); ?></div>
                <span><?php echo $_SESSION["username"]; ?></span>
            </div>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
        </div>

        <!-- القائمة -->
        <div class="nav">
            <a href="index.php"><i class="fas fa-home"></i> الرئيسية</a>
            <a href="tasks.php" class="active"><i class="fas fa-tasks"></i> المهام</a>
        </div>

        <!-- رأس الصفحة -->
        <div class="page-header">
            <h1 class="page-title"><i class="fas fa-tasks"></i> إدارة المهام</h1>
            <button onclick="showAddForm()" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة مهمة جديدة</button>
        </div>

        <!-- نموذج إضافة مهمة -->
        <div class="form-container" id="addForm" style="display: none;">
            <h2 style="margin-bottom: 1.5rem;">إضافة مهمة جديدة</h2>
            <form action="add_task.php" method="post">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="title">عنوان المهمة</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="assigned_to">المكلف بالمهمة</label>
                            <input type="text" class="form-control" id="assigned_to" name="assigned_to" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">وصف المهمة</label>
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="due_date">تاريخ الاستحقاق</label>
                            <input type="date" class="form-control" id="due_date" name="due_date" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="priority">الأولوية</label>
                            <select class="form-control" id="priority" name="priority" required>
                                <option value="low">منخفضة</option>
                                <option value="medium" selected>متوسطة</option>
                                <option value="high">عالية</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="status">الحالة</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="pending">قيد الانتظار</option>
                                <option value="in_progress">قيد التنفيذ</option>
                                <option value="completed">مكتملة</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ المهمة</button>
                    <button type="button" onclick="hideAddForm()" class="btn" style="background: #6c757d; color: white;"><i class="fas fa-times"></i> إلغاء</button>
                </div>
            </form>
        </div>

        <!-- جدول المهام -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>عنوان المهمة</th>
                        <th>المكلف</th>
                        <th>الحالة</th>
                        <th>الأولوية</th>
                        <th>تاريخ الاستحقاق</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($tasks) > 0): ?>
                        <?php foreach($tasks as $task): ?>
                            <?php
                            // تحديد لون الحالة
                            $status_class = '';
                            $status_text = '';
                            switch($task['status']) {
                                case 'pending':
                                    $status_class = 'badge-warning';
                                    $status_text = 'قيد الانتظار';
                                    break;
                                case 'in_progress':
                                    $status_class = 'badge-info';
                                    $status_text = 'قيد التنفيذ';
                                    break;
                                case 'completed':
                                    $status_class = 'badge-success';
                                    $status_text = 'مكتملة';
                                    break;
                            }
                            
                            // تحديد لون الأولوية
                            $priority_class = '';
                            $priority_text = '';
                            switch($task['priority']) {
                                case 'low':
                                    $priority_class = 'badge-success';
                                    $priority_text = 'منخفضة';
                                    break;
                                case 'medium':
                                    $priority_class = 'badge-info';
                                    $priority_text = 'متوسطة';
                                    break;
                                case 'high':
                                    $priority_class = 'badge-danger';
                                    $priority_text = 'عالية';
                                    break;
                            }
                            
                            // التحقق إذا كانت المهمة متأخرة
                            $is_overdue = ($task['due_date'] < date('Y-m-d') && $task['status'] != 'completed');
                            $due_date_class = $is_overdue ? 'style="color: var(--warning); font-weight: bold;"' : '';
                            ?>
                            <tr>
                                <td><?php echo $task['title']; ?></td>
                                <td><?php echo $task['assigned_to']; ?></td>
                                <td><span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                                <td><span class="badge <?php echo $priority_class; ?>"><?php echo $priority_text; ?></span></td>
                                <td><span <?php echo $due_date_class; ?>><?php echo $task['due_date']; ?></span></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit_task.php?id=<?php echo $task['id']; ?>" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                                        <a href="tasks.php?delete_id=<?php echo $task['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذه المهمة؟')"><i class="fas fa-trash"></i></a>
                                        <?php if($task['status'] != 'completed'): ?>
                                            <a href="tasks.php?update_status=completed&id=<?php echo $task['id']; ?>" class="btn btn-success btn-sm" title="تم الإنجاز"><i class="fas fa-check"></i></a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">لا توجد مهام مسجلة</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function showAddForm() {
            document.getElementById('addForm').style.display = 'block';
        }

        function hideAddForm() {
            document.getElementById('addForm').style.display = 'none';
        }
    </script>
</body>
</html>
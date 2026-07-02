<?php
include "config.php";
checkLogin();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];
    $assigned_to = $_POST['assigned_to'];
    
    $sql = "INSERT INTO tasks (title, description, status, priority, due_date, assigned_to) 
            VALUES ('$title', '$description', '$status', '$priority', '$due_date', '$assigned_to')";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: tasks.php?message=تم إضافة المهمة بنجاح");
        exit();
    } else {
        header("Location: tasks.php?error=حدث خطأ أثناء إضافة المهمة");
        exit();
    }
}
?>
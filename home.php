<?php
session_start();

// التحقق من أن المستخدم مسجل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// الحماية من XSS عند عرض اسم المستخدم
$display_username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الصفحة الرئيسية</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; text-align: center; padding-top: 50px; }
        .container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: inline-block; min-width: 400px; }
        h1 { color: #333; }
        .welcome-msg { font-size: 1.2em; margin-bottom: 20px; }
        .logout-btn { padding: 10px 20px; background: #dc3545; color: white; text-decoration: none; border-radius: 4px; }
        .logout-btn:hover { background: #c82333; }
    </style>
</head>
<body>
    <div class="container">
        <h1>مرحباً بك في النظام الآمن</h1>
        <p class="welcome-msg">أهلاً بك يا <strong><?php echo $display_username; ?></strong>!</p>
        <p>لقد تم تسجيل دخولك بنجاح باستخدام نظام يعتمد على <strong>PDO</strong> وتشفير <strong>Password Hashing</strong>.</p>
        <hr>
        <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
    </div>
</body>
</html>

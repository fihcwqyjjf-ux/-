<?php
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        // تشفير كلمة المرور باستخدام Hash
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hashed_password]);
            $message = "تم إنشاء الحساب بنجاح! يمكنك الآن <a href='login.php'>تسجيل الدخول</a>.";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Unique constraint violation
                $message = "اسم المستخدم موجود مسبقاً، اختر اسماً آخر.";
            } else {
                $message = "حدث خطأ أثناء التسجيل: " . $e->getMessage();
            }
        }
    } else {
        $message = "يرجى ملء جميع الحقول.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب جديد</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 300px; }
        h2 { text-align: center; color: #333; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; border: none; color: white; border-radius: 4px; cursor: pointer; }
        button:hover { background: #218838; }
        .message { text-align: center; margin-bottom: 10px; color: #d9534f; }
    </style>
</head>
<body>
    <div class="container">
        <h2>إنشاء حساب</h2>
        <?php if ($message): ?>
            <div class="message"><?php echo $message; // ملاحظة: الرابط في الرسالة آمن هنا، ولكن يجب الحذر من XSS دائماً ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <button type="submit">تسجيل</button>
        </form>
        <p style="text-align:center;">لديك حساب؟ <a href="login.php">سجل دخولك هنا</a></p>
    </div>
</body>
</html>

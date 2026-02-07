<?php
$database_path = __DIR__ . '/database.sqlite';

try {
    $pdo = new PDO("sqlite:" . $database_path);
    // ضبط وضع الأخطاء لإظهار الاستثناءات
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // ضبط جلب البيانات كمصفوفة ترابطية بشكل افتراضي
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>

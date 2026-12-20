<?php
// ملف إنشاء قاعدة البيانات: شغّله مرة واحدة من المتصفح ثم احذفه أو اتركه دون استخدام
require_once 'db.php';
header('Content-Type: text/html; charset=utf-8');
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `' . DB_NAME . '`');

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(60) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin','enduser') NOT NULL DEFAULT 'enduser',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        price DECIMAL(10,2) NOT NULL DEFAULT 0,
        coupon DECIMAL(5,2) NOT NULL DEFAULT 0,
        quantity INT NOT NULL DEFAULT 0,
        image VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    $exists = $pdo->query("SELECT COUNT(*) FROM users WHERE username='admin'")->fetchColumn();
    if (!$exists) {
        $st = $pdo->prepare("INSERT INTO users (username,password,role) VALUES ('admin',?, 'admin')");
        $st->execute([password_hash('admin123', PASSWORD_DEFAULT)]);
    }
    echo '<h2 dir="rtl" style="font-family:sans-serif">تم إنشاء قاعدة البيانات بنجاح ✔</h2>
            <p dir="rtl" style="font-family:sans-serif">المستخدم: <b>admin</b> — كلمة المرور: <b>admin123</b><br>
            <a href="index.php">الذهاب لتسجيل الدخول</a></p>';
} catch (PDOException $e) {
    echo '<p dir="rtl" style="color:red">خطأ: ' . htmlspecialchars($e->getMessage()) . '</p>';
}

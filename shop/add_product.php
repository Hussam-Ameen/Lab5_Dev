<?php
require_once 'functions.php';
require_login(true);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $img = upload_image($_FILES['image'] ?? []);
    db()->prepare('INSERT INTO products (name,price,coupon,quantity,image) VALUES (?,?,?,?,?)')
        ->execute([trim($_POST['name']), (float)$_POST['price'], (float)$_POST['coupon'], (int)$_POST['quantity'], $img]);
    flash('تمت إضافة المنتج بنجاح');
    header('Location: products.php'); exit; // الانتقال لواجهة المنتجات
}
head('إضافة منتج'); ?>
<h1 class="title">إضافة منتج</h1>
<?php product_form([], 'حفظ'); foot();

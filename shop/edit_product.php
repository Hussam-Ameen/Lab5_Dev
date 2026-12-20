<?php
require_once 'functions.php';
require_login(true);
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare('SELECT * FROM products WHERE id=?'); $st->execute([$id]);
$p = $st->fetch();
if (!$p) { header('Location: products.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $img = upload_image($_FILES['image'] ?? [], $p['image']);
    db()->prepare('UPDATE products SET name=?,price=?,coupon=?,quantity=?,image=? WHERE id=?')
        ->execute([trim($_POST['name']), (float)$_POST['price'], (float)$_POST['coupon'], (int)$_POST['quantity'], $img, $id]);
    flash('تم تحديث المنتج');
    header('Location: products.php'); exit;
}
head('تعديل المنتج'); ?>
<h1 class="title">تعديل المنتج</h1>
<?php product_form($p, 'تحديث'); foot();

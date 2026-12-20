<?php
require_once 'functions.php';
require_login(true);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = (int)$_POST['delete'];
    $st = db()->prepare('SELECT image FROM products WHERE id=?'); $st->execute([$id]);
    if ($img = $st->fetchColumn()) @unlink('uploads/' . $img);
    db()->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
    flash('تم حذف المنتج'); header('Location: products.php'); exit;
}
$items = db()->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
head('المنتجات'); ?>
<div class="page-head"><h1 class="title">المنتجات</h1><a class="btn btn-primary" href="add_product.php">＋ إضافة منتج</a></div>
<?php flash(); ?>
<?php if (!$items): ?>
  <div class="empty">لا توجد منتجات بعد. <a href="add_product.php">أضف أول منتج</a></div>
<?php else: ?>
<div class="grid">
<?php foreach ($items as $p): ?>
  <article class="pcard">
    <?= product_img($p['image']) ?>
    <div class="pbody">
      <h3><?= e($p['name']) ?></h3>
      <div class="meta"><span class="price"><?= number_format($p['price'], 2) ?></span>
        <?php if ($p['coupon'] > 0): ?><span class="chip">خصم <?= (float)$p['coupon'] ?>%</span><?php endif; ?></div>
      <div class="stock <?= $p['quantity'] <= 5 ? 'low' : '' ?>">المتبقي: <?= (int)$p['quantity'] ?></div>
    </div>
    <div class="pactions">
      <a class="btn btn-warn" href="edit_product.php?id=<?= $p['id'] ?>">تعديل</a>
      <form method="post" onsubmit="return confirm('هل تريد حذف هذا المنتج؟')">
        <button class="btn btn-danger" name="delete" value="<?= $p['id'] ?>">حذف</button></form>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php endif; foot();

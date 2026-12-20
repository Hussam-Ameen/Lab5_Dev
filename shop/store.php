<?php
require_once 'functions.php';
require_login();
$items = db()->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
head('منتجات المحل', 'store'); ?>
<h1 class="title">منتجات المحل</h1>
<div class="card table-card"><table>
  <thead><tr><th>صورة المنتج</th><th>اسم المنتج</th><th>سعر المنتج</th><th>كوبون الخصم</th><th>المبلغ المتبقي</th></tr></thead>
  <tbody>
  <?php foreach ($items as $p): ?>
    <tr><td><?= product_img($p['image'], 'tthumb') ?></td>
        <td><b><?= e($p['name']) ?></b></td>
        <td><?= number_format($p['price'], 2) ?></td>
        <td><?= (float)$p['coupon'] ?>%</td>
        <td><span class="stock <?= $p['quantity'] <= 5 ? 'low' : '' ?>"><?= (int)$p['quantity'] ?></span></td></tr>
  <?php endforeach; if (!$items) echo '<tr><td colspan="5" class="empty">لا توجد منتجات حالياً</td></tr>'; ?>
  </tbody></table></div>
<?php foot();

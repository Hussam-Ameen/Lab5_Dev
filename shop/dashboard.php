<?php
require_once 'functions.php';
require_login(true);
$pc = db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
$uc = db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
$low = db()->query('SELECT COUNT(*) FROM products WHERE quantity <= 5')->fetchColumn();
head('لوحة التحكم'); ?>
<h1 class="title">مرحباً، <?= e($_SESSION['user']['username']) ?></h1>
<?php flash(); ?>
<div class="stats">
  <div class="stat"><b><?= $pc ?></b>منتج في المتجر</div>
  <div class="stat"><b><?= $uc ?></b>مستخدم مسجّل</div>
  <div class="stat warn"><b><?= $low ?></b>منتج قارب على النفاد</div>
</div>
<div class="actions-grid">
  <a class="big-action" href="add_product.php"><span>＋</span>إضافة منتج</a>
  <a class="big-action" href="users.php"><span>☺</span>إدارة المستخدمين</a>
  <a class="big-action" href="products.php"><span>▦</span>عرض المنتجات</a>
</div>
<?php foot();

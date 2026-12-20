<?php
require_once 'functions.php';
require_login(true);
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        if ((int)$_POST['delete'] !== (int)$_SESSION['user']['id']) {
            db()->prepare('DELETE FROM users WHERE id=?')->execute([(int)$_POST['delete']]);
            flash('تم حذف المستخدم');
        }
        header('Location: users.php'); exit;
    }
    $name = trim($_POST['username']); $role = $_POST['role'] === 'admin' ? 'admin' : 'enduser';
    if (strlen($_POST['password']) < 4) $err = 'كلمة السر يجب ألا تقل عن 4 أحرف';
    else try {
        db()->prepare('INSERT INTO users (username,password,role) VALUES (?,?,?)')
            ->execute([$name, password_hash($_POST['password'], PASSWORD_DEFAULT), $role]);
        flash('تم إنشاء الحساب'); header('Location: users.php'); exit;
    } catch (PDOException $e) { $err = 'اسم المستخدم مستخدم مسبقاً'; }
}
$users = db()->query('SELECT * FROM users ORDER BY id')->fetchAll();
head('إدارة المستخدمين'); ?>
<h1 class="title">إدارة المستخدمين</h1>
<?php flash(); if ($err) echo '<div class="alert err">' . e($err) . '</div>'; ?>
<div class="two-col">
  <form method="post" class="card form">
    <label>اسم المستخدم<input name="username" required></label>
    <label>كلمة السر<input type="password" name="password" required></label>
    <label>نوع الحساب
      <select name="role"><option value="enduser">enduser — عرض المنتجات فقط</option><option value="admin">admin — لوحة التحكم الكاملة</option></select>
    </label>
    <p class="hint">مستخدم admin يدخل إلى لوحة التحكم، ومستخدم enduser يدخل إلى واجهة عرض المنتجات فقط.</p>
    <button class="btn btn-primary">حفظ</button>
  </form>
  <div class="card table-card"><table>
    <thead><tr><th>المستخدم</th><th>النوع</th><th></th></tr></thead><tbody>
    <?php foreach ($users as $u): ?>
      <tr><td><?= e($u['username']) ?></td>
          <td><span class="chip <?= $u['role'] ?>"><?= e($u['role']) ?></span></td>
          <td><?php if ($u['id'] != $_SESSION['user']['id']): ?>
            <form method="post" onsubmit="return confirm('حذف المستخدم؟')"><button class="btn btn-danger sm" name="delete" value="<?= $u['id'] ?>">حذف</button></form>
          <?php endif; ?></td></tr>
    <?php endforeach; ?></tbody></table></div>
</div>
<?php foot();

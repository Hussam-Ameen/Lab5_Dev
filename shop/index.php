<?php
require_once 'functions.php';
if (!empty($_SESSION['user'])) {
    header('Location: ' . ($_SESSION['user']['role'] === 'admin' ? 'dashboard.php' : 'store.php')); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = db()->prepare('SELECT * FROM users WHERE username = ?');
    $st->execute([trim($_POST['username'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'username' => $u['username'], 'role' => $u['role']];
        // admin → لوحة التحكم ، enduser → عرض المنتجات فقط
        header('Location: ' . ($u['role'] === 'admin' ? 'dashboard.php' : 'store.php')); exit;
    }
    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
}
head('تسجيل الدخول', 'login'); ?>
<div class="login-wrap">
  <div class="login-art"><h1>متجري</h1><p>أدر منتجاتك ومخزونك وعملاءك من مكان واحد.</p></div>
  <form method="post" class="login-card">
    <h2>تسجيل الدخول</h2>
    <?php if ($error) echo '<div class="alert err">' . e($error) . '</div>'; ?>
    <label>اسم المستخدم<input name="username" required autofocus></label>
    <label>كلمة السر<input type="password" name="password" required></label>
    <button class="btn btn-primary block">دخول</button>
  </form>
</div>
<?php foot();

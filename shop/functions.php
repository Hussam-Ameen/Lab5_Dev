<?php
// دوال مشتركة: الجلسات، الحماية، القالب، رفع الصور
session_start();
require_once 'db.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function require_login(bool $adminOnly = false): void {
    if (empty($_SESSION['user'])) { header('Location: index.php'); exit; }
    if ($adminOnly && $_SESSION['user']['role'] !== 'admin') { header('Location: store.php'); exit; }
}

function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return; }
    if (!empty($_SESSION['flash'])) {
        [$m, $t] = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert ' . e($t) . '">' . e($m) . '</div>';
    }
}

function head(string $title, string $mode = 'admin'): void {
    $GLOBALS['layout_mode'] = $mode;
    $page = basename($_SERVER['PHP_SELF']);
    $link = fn($f, $t, $i) => '<a href="' . $f . '" class="' . ($page === $f ? 'active' : '') . '"><span>' . $i . '</span>' . $t . '</a>';
    echo '<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($title) . '</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"></head><body class="mode-' . $mode . '">';
    if ($mode === 'admin') {
        echo '<div class="layout"><aside class="sidebar"><div class="brand">متجري<small>لوحة التحكم</small></div><nav>'
            . $link('dashboard.php', 'الرئيسية', '◧')
            . $link('products.php', 'المنتجات', '▦')
            . $link('add_product.php', 'إضافة منتج', '＋')
            . $link('users.php', 'إدارة المستخدمين', '☺')
            . $link('store.php', 'عرض المتجر', '◎')
            . '</nav><a class="logout" href="logout.php">تسجيل خروج</a></aside><main class="content">';
    } elseif ($mode === 'store') {
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
        echo '<header class="topbar"><div class="brand">متجري</div><div class="top-actions">'
            . ($isAdmin ? '<a class="btn btn-ghost" href="dashboard.php">لوحة التحكم</a>' : '')
            . '<span class="who">' . e($_SESSION['user']['username'] ?? '') . '</span>
            <a class="btn btn-danger" href="logout.php">تسجيل خروج</a></div></header><main class="content wide">';
    }
}

function foot(): void {
    if (($GLOBALS['layout_mode'] ?? '') === 'admin') echo '</main></div>';
    elseif (($GLOBALS['layout_mode'] ?? '') === 'store') echo '</main>';
    echo '</body></html>';
}

function upload_image(array $file, ?string $old = null): ?string {
    if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) return $old;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) return $old;
    if (!is_dir('uploads')) mkdir('uploads', 0777, true);
    $name = uniqid('p_') . '.' . $ext;
    move_uploaded_file($file['tmp_name'], 'uploads/' . $name);
    if ($old && is_file('uploads/' . $old)) unlink('uploads/' . $old);
    return $name;
}

function product_img(?string $img, string $cls = 'pimg'): string {
    return $img && is_file('uploads/' . $img)
        ? '<img class="' . $cls . '" src="uploads/' . e($img) . '" alt="">'
        : '<div class="' . $cls . ' noimg">بدون صورة</div>';
}

// نموذج مشترك لإضافة وتعديل المنتج
function product_form(array $p, string $btn): void { ?>
<form method="post" enctype="multipart/form-data" class="card form">
<label>اسم المنتج<input name="name" required value="<?= e($p['name'] ?? '') ?>"></label>
<div class="row2">
<label>سعر المنتج<input type="number" step="0.01" min="0" name="price" required value="<?= e($p['price'] ?? '') ?>"></label>
<label>كوبون الخصم (%)<input type="number" step="0.01" min="0" max="100" name="coupon" value="<?= e($p['coupon'] ?? 0) ?>"></label>
</div>
<label>الكمية المتبقية<input type="number" min="0" name="quantity" required value="<?= e($p['quantity'] ?? '') ?>"></label>
<label>صورة المنتج<input type="file" name="image" accept="image/*"></label>
<?php if (!empty($p['image'])) echo product_img($p['image'], 'thumb'); ?>
<div class="actions">
<button class="btn btn-primary"><?= e($btn) ?></button>
<a class="btn btn-ghost" href="products.php">إلغاء</a>
</div>
</form>
<?php }

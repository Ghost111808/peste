<?php
/**
 * account.php — عضویت و ورود مشتریان (CSRF + محدودسازی نرخ + هش امن)
 * Customer registration & login page (markup identical to the design).
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'fa'; $NAV = '';
$LANG_SWITCH = ['fa' => 'account.php', 'en' => 'account-en.php'];

// مدیر واردشده مستقیماً به پنل مدیریت می‌رود / logged-in admin goes straight to the panel
if (admin_logged_in()) {
    header('Location: admin/index.php');
    exit;
}

// کاربر واردشده به داشبورد می‌رود
if (user_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$flash = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $mode = $_POST['mode'] ?? '';
    if ($mode === 'register') {
        [$ok, $err] = auth_register(
            req_str($_POST, 'reg_username', 50),
            req_str($_POST, 'reg_email', 150),
            (string)($_POST['reg_pass'] ?? ''),
            (string)($_POST['reg_pass2'] ?? '')
        );
        if ($ok) {
            // ورود خودکار پس از ثبت‌نام
            auth_login(req_str($_POST, 'reg_username', 50), (string)($_POST['reg_pass'] ?? ''), false);
            header('Location: dashboard.php');
            exit;
        }
        $errors[] = $err;
    } elseif ($mode === 'login') {
        $loginUser = req_str($_POST, 'login_user', 150);
        $loginPass = (string)($_POST['login_pass'] ?? '');
        $remember  = !empty($_POST['remember']);

        // ۱) اکانت مدیر: اگر مشخصات با حساب مدیرِ ساخته‌شده در ویزارد نصب مطابقت داشت،
        //    نشست ادمین ساخته می‌شود و کاربر مستقیماً به پنل مدیریت هدایت می‌شود.
        [$aok, $aerr] = admin_auth_login($loginUser, $loginPass);
        if ($aok) {
            header('Location: admin/index.php');
            exit;
        }

        // ۲) ورود عادی مشتری
        [$ok, $err] = auth_login($loginUser, $loginPass, $remember);
        if ($ok) {
            header('Location: dashboard.php');
            exit;
        }
        // اگر پیام مخصوص مدیر (مثل قفل موقت) موجود باشد اولویت دارد
        $errors[] = $aerr !== null ? $aerr : (string)$err;
    }
}

$footer_cats = footer_categories($LANG);
$SEO = [
    'title' => 'ورود و عضویت | ' . s('site_title', 'فروشگاه پسته ایرانی'),
    'desc'  => 'ورود به حساب کاربری یا ثبت‌نام در فروشگاه پسته ایرانی برای پیگیری سفارش‌ها.',
    'path'  => 'account.php',
    'noindex' => true,
];
?><!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo e($SEO['title']); ?></title>
<?php seo_render($SEO); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css?v=12">
<link rel="stylesheet" href="css/extra.css?v=12">
</head>
<body>


<?php require __DIR__ . '/includes/layout/header-fa.php'; ?>

<div class="container">
  <div class="auth-wrap">
<?php foreach ($errors as $er): ?>
<p class="form-note err"><?php echo e($er); ?></p>
<?php endforeach; ?>
<div class="auth-col">
  <div class="auth-head">عضویت</div>
  <div class="auth-card">
    <form method="post" action="account.php">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="mode" value="register">
      <div class="f-field"><label class="f-label">نام کاربری <span class="req">*</span></label><input class="f-input" type="text" name="reg_username" required maxlength="50" value="<?php echo e($_POST['reg_username'] ?? ''); ?>"></div>
      <div class="f-field"><label class="f-label">آدرس ایمیل <span class="req">*</span></label><input class="f-input" type="email" name="reg_email" dir="ltr" required maxlength="150" value="<?php echo e($_POST['reg_email'] ?? ''); ?>"></div>
      <div class="f-field"><label class="f-label">گذرواژه <span class="req">*</span></label>
        <div class="f-pass"><input class="f-input" type="password" name="reg_pass" required minlength="8"><button type="button" class="f-eye" aria-label="show password"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.6 12 C5.4 6.9 8.6 4.9 12 4.9 c3.4 0 6.6 2 9.4 7.1 c-2.8 5.1-6 7.1-9.4 7.1 c-3.4 0-6.6-2-9.4-7.1 Z"/><circle cx="12" cy="12" r="2.7"/></svg></button></div>
        <div class="a-help" style="font-size:12px;color:var(--text-soft);margin-top:6px">حداقل ۸ کاراکتر شامل حرف و عدد.</div>
      </div>
      <div class="f-field"><label class="f-label">تکرار گذرواژه <span class="req">*</span></label><input class="f-input" type="password" name="reg_pass2" required minlength="8"></div>
      <p class="f-privacy">اطلاعات شخصی شما برای پردازش سفارش‌ها و پشتیبانی از تجربه خرید شما در این وب‌سایت استفاده می‌شود و برای اهداف دیگری که در <b>حریم خصوصی</b> توضیح داده شده است، حفظ می‌شود.</p>
      <div class="f-end"><button class="btn btn-dark" type="submit">عضویت</button></div>
    </form>
  </div>
</div>
<div class="auth-col">
  <div class="auth-head">ورود</div>
  <div class="auth-card">
    <form method="post" action="account.php">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="mode" value="login">
      <div class="f-field"><label class="f-label">نام کاربری یا آدرس ایمیل <span class="req">*</span></label><input class="f-input" type="text" name="login_user" required maxlength="150"></div>
      <div class="f-field"><label class="f-label">گذرواژه <span class="req">*</span></label>
        <div class="f-pass"><input class="f-input" type="password" name="login_pass" required><button type="button" class="f-eye" aria-label="show password"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.6 12 C5.4 6.9 8.6 4.9 12 4.9 c3.4 0 6.6 2 9.4 7.1 c-2.8 5.1-6 7.1-9.4 7.1 c-3.4 0-6.6-2-9.4-7.1 Z"/><circle cx="12" cy="12" r="2.7"/></svg></button></div>
      </div>
      <div class="f-row">
        <button class="btn btn-dark" type="submit">ورود</button>
        <label class="f-check"><input type="checkbox" name="remember" value="1"><span>مرا به خاطر بسپار</span></label>
      </div>
      <a class="f-link" href="forgot-password.php">گذرواژه خود را فراموش کرده اید؟</a>
    </form>
  </div>
</div></div>
</div>


<?php require __DIR__ . '/includes/layout/footer-fa.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>

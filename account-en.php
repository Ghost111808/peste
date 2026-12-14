<?php
/**
 * account-en.php — English registration & login page
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'en'; $NAV = '';
$LANG_SWITCH = ['fa' => 'account.php', 'en' => 'account-en.php'];

// Logged-in admin goes straight to the admin panel / مدیر واردشده مستقیماً به پنل مدیریت می‌رود
if (admin_logged_in()) {
    header('Location: admin/index.php');
    exit;
}

if (user_logged_in()) {
    header('Location: dashboard.php?lang=en');
    exit;
}

$errors = [];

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
            auth_login(req_str($_POST, 'reg_username', 50), (string)($_POST['reg_pass'] ?? ''), false);
            header('Location: dashboard.php?lang=en');
            exit;
        }
        $errors[] = $err;
    } elseif ($mode === 'login') {
        $loginUser = req_str($_POST, 'login_user', 150);
        $loginPass = (string)($_POST['login_pass'] ?? '');
        $remember  = !empty($_POST['remember']);

        // 1) Admin account: credentials matching the wizard-created admin account
        //    start an admin session and redirect straight to the admin panel.
        [$aok, $aerr] = admin_auth_login($loginUser, $loginPass);
        if ($aok) {
            header('Location: admin/index.php');
            exit;
        }

        // 2) Regular customer login
        [$ok, $err] = auth_login($loginUser, $loginPass, $remember);
        if ($ok) {
            header('Location: dashboard.php?lang=en');
            exit;
        }
        // Admin-specific message (e.g. temporary lockout) takes priority
        $errors[] = $aerr !== null ? $aerr : (string)$err;
    }
}

$footer_cats = footer_categories($LANG);
$SEO = [
    'title' => 'Login & Register | ' . s('site_title_en', 'Iranian Pistachio Store'),
    'desc'  => 'Sign in to your account or register to track your orders.',
    'path'  => 'account-en.php',
    'noindex' => true,
];
?><!DOCTYPE html>
<html lang="en" dir="ltr">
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


<?php require __DIR__ . '/includes/layout/header-en.php'; ?>

<div class="container">
  <div class="auth-wrap">
<?php foreach ($errors as $er): ?>
<p class="form-note err"><?php echo e($er); ?></p>
<?php endforeach; ?>
<div class="auth-col">
  <div class="auth-head">Register</div>
  <div class="auth-card">
    <form method="post" action="account-en.php">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="mode" value="register">
      <div class="f-field"><label class="f-label">Username <span class="req">*</span></label><input class="f-input" type="text" name="reg_username" required maxlength="50" value="<?php echo e($_POST['reg_username'] ?? ''); ?>"></div>
      <div class="f-field"><label class="f-label">Email address <span class="req">*</span></label><input class="f-input" type="email" name="reg_email" dir="ltr" required maxlength="150" value="<?php echo e($_POST['reg_email'] ?? ''); ?>"></div>
      <div class="f-field"><label class="f-label">Password <span class="req">*</span></label>
        <div class="f-pass"><input class="f-input" type="password" name="reg_pass" required minlength="8"><button type="button" class="f-eye" aria-label="show password"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.6 12 C5.4 6.9 8.6 4.9 12 4.9 c3.4 0 6.6 2 9.4 7.1 c-2.8 5.1-6 7.1-9.4 7.1 c-3.4 0-6.6-2-9.4-7.1 Z"/><circle cx="12" cy="12" r="2.7"/></svg></button></div>
        <div class="a-help" style="font-size:12px;color:var(--text-soft);margin-top:6px">At least 8 characters with letters and numbers.</div>
      </div>
      <div class="f-field"><label class="f-label">Repeat password <span class="req">*</span></label><input class="f-input" type="password" name="reg_pass2" required minlength="8"></div>
      <p class="f-privacy">Your personal data is used to process orders and support your shopping experience on this website, and is kept as described in <b>Privacy Policy</b>.</p>
      <div class="f-end"><button class="btn btn-dark" type="submit">Register</button></div>
    </form>
  </div>
</div>
<div class="auth-col">
  <div class="auth-head">Login</div>
  <div class="auth-card">
    <form method="post" action="account-en.php">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="mode" value="login">
      <div class="f-field"><label class="f-label">Username or email address <span class="req">*</span></label><input class="f-input" type="text" name="login_user" required maxlength="150"></div>
      <div class="f-field"><label class="f-label">Password <span class="req">*</span></label>
        <div class="f-pass"><input class="f-input" type="password" name="login_pass" required><button type="button" class="f-eye" aria-label="show password"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.6 12 C5.4 6.9 8.6 4.9 12 4.9 c3.4 0 6.6 2 9.4 7.1 c-2.8 5.1-6 7.1-9.4 7.1 c-3.4 0-6.6-2-9.4-7.1 Z"/><circle cx="12" cy="12" r="2.7"/></svg></button></div>
      </div>
      <div class="f-row">
        <button class="btn btn-dark" type="submit">Login</button>
        <label class="f-check"><input type="checkbox" name="remember" value="1"><span>Remember me</span></label>
      </div>
      <a class="f-link" href="forgot-password-en.php">Lost your password?</a>
    </form>
  </div>
</div></div>
</div>


<?php require __DIR__ . '/includes/layout/footer-en.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>

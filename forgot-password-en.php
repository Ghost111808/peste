<?php
/**
 * forgot-password-en.php — English password recovery
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'en'; $NAV = '';
$LANG_SWITCH = ['fa' => 'forgot-password.php', 'en' => 'forgot-password-en.php'];

$errors = [];
$message = null;
$step = 'request';
$token = (isset($_GET['token']) && is_string($_GET['token']) && ctype_xdigit($_GET['token']) && strlen($_GET['token']) === 64) ? $_GET['token'] : '';
if ($token !== '') {
    $step = 'reset';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    if (($_POST['mode'] ?? '') === 'request') {
        [$ok, $message, $genToken] = auth_forgot(req_str($_POST, 'email', 150));
        if ($ok && $genToken) {
            $resetLink = site_url() . '/forgot-password-en.php?token=' . $genToken;
            @mail(req_str($_POST, 'email', 150),
                'Password reset - Iranian Pistachio Store',
                "Click the link below to set a new password:\n$resetLink\n\nThe link is valid for 30 minutes.",
                'From: ' . s('contact_email', 'no-reply@localhost'));
            @file_put_contents(BASE_PATH . '/storage/logs/mail.log',
                date('Y-m-d H:i:s') . " reset-link: $resetLink\n", FILE_APPEND);
            if (APP_ENV === 'development') {
                $devLink = $resetLink;
            }
        }
        $step = 'request-done';
    } elseif (($_POST['mode'] ?? '') === 'reset') {
        $t = req_str($_POST, 'token', 64);
        [$ok, $message] = auth_reset($t, (string)($_POST['password'] ?? ''), (string)($_POST['password2'] ?? ''));
        $step = $ok ? 'done' : 'reset';
        if (!$ok) {
            $errors[] = $message;
            $message = null;
            $token = $t;
        }
    }
}

$footer_cats = footer_categories($LANG);
$SEO = ['title' => 'Password Recovery | ' . s('site_title_en', 'Iranian Pistachio Store'), 'desc' => 'Recover your account password.', 'path' => 'forgot-password-en.php', 'noindex' => true];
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
  <div class="breadcrumb"><a href="index-en.php">Home</a><span class="sep">/</span>Password recovery</div>

  <div class="auth-wrap">
    <div class="auth-col" style="width:100%">
      <div class="auth-head">Password recovery</div>
      <div class="auth-card">
        <?php if ($step === 'done'): ?>
          <p class="form-note ok"><?php echo e($message); ?></p>
          <a class="btn btn-dark" href="account-en.php">Sign in</a>
        <?php elseif ($step === 'request-done'): ?>
          <p class="form-note ok"><?php echo e($message); ?></p>
          <?php if (!empty($devLink)): ?><p class="form-note" dir="ltr" style="word-break:break-all"><?php echo e($devLink); ?></p><?php endif; ?>
          <a class="btn btn-outline" href="account-en.php">Back to login</a>
        <?php elseif ($step === 'reset'): ?>
          <?php foreach ($errors as $er): ?><p class="form-note err"><?php echo e($er); ?></p><?php endforeach; ?>
          <form method="post" action="forgot-password-en.php<?php echo $token ? '?token=' . e($token) : ''; ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="mode" value="reset">
            <input type="hidden" name="token" value="<?php echo e($token); ?>">
            <div class="f-field"><label class="f-label">New password <span class="req">*</span></label>
              <div class="f-pass"><input class="f-input" type="password" name="password" required minlength="8"><button type="button" class="f-eye" aria-label="show password"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.6 12 C5.4 6.9 8.6 4.9 12 4.9 c3.4 0 6.6 2 9.4 7.1 c-2.8 5.1-6 7.1-9.4 7.1 c-3.4 0-6.6-2-9.4-7.1 Z"/><circle cx="12" cy="12" r="2.7"/></svg></button></div>
            </div>
            <div class="f-field"><label class="f-label">Repeat new password <span class="req">*</span></label><input class="f-input" type="password" name="password2" required minlength="8"></div>
            <div class="f-end"><button class="btn btn-dark" type="submit">Change password</button></div>
          </form>
        <?php else: ?>
          <p>Enter your username or email and we will send you a recovery link.</p>
          <form method="post" action="forgot-password-en.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="mode" value="request">
            <div class="f-field"><label class="f-label">Username or email <span class="req">*</span></label><input class="f-input" type="text" name="email" required maxlength="150"></div>
            <div class="f-end"><button class="btn btn-dark" type="submit">Send recovery link</button></div>
          </form>
          <a class="f-link" href="account-en.php">Back to login page</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>


<?php require __DIR__ . '/includes/layout/footer-en.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>

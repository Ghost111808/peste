<?php
/**
 * post-en.php — English single post page with comments (same theme)
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/datalayer.php';
$LANG = 'en'; $NAV = 'blog';
$LANG_SWITCH = ['fa' => 'post.php?p=' . ($_GET['p'] ?? ''), 'en' => 'post-en.php?p=' . ($_GET['p'] ?? '')];

$slug = req_str($_GET, 'p', 160);
$post = $slug !== '' ? post_find($slug) : null;
if (!$post) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
post_track_view((int)$post['id']);

$flash = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'comment') {
    csrf_require();
    $name = req_str($_POST, 'name', 100);
    $body = req_str($_POST, 'body', 2000);
    $ok = false;
    if (mb_strlen($name) >= 2 && mb_strlen($body) >= 5) {
        if (rate_limit(rate_key('comment'), 5, 600)) {
            q('INSERT INTO `' . T('post_comments') . '` (`post_id`, `name`, `email`, `body`, `status`, `created_at`)
               VALUES (?, ?, NULL, ?, 0, ?)',
              [(int)$post['id'], $name, $body, date('Y-m-d H:i:s')]);
            $ok = true;
        }
    }
    header('Location: ' . post_url($LANG, (string)$post['slug']) . ($ok ? '?sent=1' : '?sent=0'));
    exit;
}
$sent = isset($_GET['sent']) ? ($_GET['sent'] === '1'
    ? ['type' => 'ok', 'msg' => 'Your comment was submitted and will appear after moderation.']
    : ['type' => 'err', 'msg' => 'Comment submission failed; check your input or try again later.']) : null;

$comments = post_comments((int)$post['id']);
$latest = posts_latest(4);
$popular = posts_popular(4);
$footer_cats = footer_categories($LANG);
$paras = array_values(array_filter(array_map('trim', explode("\n", (string)$post['body_en']))));

$SEO = [
    'title' => (string)$post['title_en'] . ' | ' . s('site_title_en', 'Iranian Pistachio Store'),
    'desc'  => excerpt((string)$post['excerpt_en'], 160),
    'path'  => 'post-en.php?p=' . rawurlencode((string)$post['slug']),
    'og_type' => 'article',
    'og_image' => 'images/' . $post['image'],
    'breadcrumb' => ['Home' => 'index-en.php', 'Blog' => 'blog-en.php', (string)$post['title_en'] => null],
    'article' => seo_article_ld($post),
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
  <div class="breadcrumb"><a href="index-en.php">Home</a><span class="sep">/</span><a href="blog-en.php">Blog</a><span class="sep">/</span><?php echo e($post['title_en']); ?></div>

  <div class="blog-layout blog-layout--post">
    <div class="wide-col">
      <article class="w-card post-single">
        <a class="w-img" href="#"><img src="images/<?php echo e($post['image']); ?>" alt="<?php echo e($post['title_en']); ?>"></a>
        <div class="w-body">
          <h1 class="post-title"><?php echo e($post['title_en']); ?></h1>
          <div class="w-meta">
            <span><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10 H21"/><path d="M8 3 V7"/><path d="M16 3 V7"/></svg><?php echo e(en_date_long((string)$post['published_at'])); ?></span>
            <span><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5 C21 16.2 17 20 12 20 C10.6 20 9.3 19.7 8.1 19.2 L3 20.5 L4.4 15.9 C3.5 14.6 3 13.1 3 11.5 C3 6.8 7 3 12 3 C17 3 21 6.8 21 11.5 Z"/></svg>Comments: <?php echo e(en_comments_label(count($comments))); ?></span>
            <span><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20 C5.5 16.5 8.5 15 12 15 s6.5 1.5 7.5 5"/></svg>Author: <?php echo e(s('author_name_en', 'Admin')); ?></span>
          </div>
          <div class="post-body">
            <?php foreach ($paras as $pp): ?><p><?php echo e($pp); ?></p><?php endforeach; ?>
          </div>
        </div>
      </article>

      <div class="pl-panel post-comments">
        <h3><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5 C21 16.2 17 20 12 20 C10.6 20 9.3 19.7 8.1 19.2 L3 20.5 L4.4 15.9 C3.5 14.6 3 13.1 3 11.5 C3 6.8 7 3 12 3 C17 3 21 6.8 21 11.5 Z"/></svg>Comments (<?php echo count($comments); ?>)</h3>
        <?php if ($sent): ?><p class="form-note <?php echo e($sent['type']); ?>"><?php echo e($sent['msg']); ?></p><?php endif; ?>
        <?php if ($comments): ?>
          <?php foreach ($comments as $cm): ?>
          <div class="review-item"><div class="r-head"><b><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20 C5.5 16.5 8.5 15 12 15 s6.5 1.5 7.5 5"/></svg></b><span><?php echo e($cm['name']); ?> · <?php echo e(en_date_long(substr((string)$cm['created_at'], 0, 10))); ?></span></div><p><?php echo e($cm['body']); ?></p></div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="review-item"><div class="r-head"><b><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20 C5.5 16.5 8.5 15 12 15 s6.5 1.5 7.5 5"/></svg></b><span>No comments yet for this post. Be the first to share your opinion!</span></div></div>
        <?php endif; ?>

        <form class="comment-form" method="post" action="post-en.php?p=<?php echo rawurlencode((string)$post['slug']); ?>">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="mode" value="comment">
          <div class="cf-grid">
            <div class="cf-field"><input class="cf-input" type="text" name="name" placeholder="Your name" required maxlength="100"></div>
          </div>
          <div class="cf-field" style="margin-top:12px"><textarea class="cf-textarea" name="body" placeholder="Your comment" required maxlength="2000"></textarea></div>
          <div class="cf-send"><button class="btn btn-dark" type="submit">Submit comment</button></div>
        </form>
      </div>
    </div>

    <aside class="blog-side">
      <div class="pl-panel">
        <h3><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3 H14 L19 8 V21 H6 Z"/><path d="M14 3 V8 H19"/><path d="M9.5 13 H15.5 M9.5 17 H15.5"/></svg>Latest posts</h3>
        <?php foreach ($latest as $lp): ?><?php echo card_blog_list($lp, $LANG); ?><?php endforeach; ?>
      </div>
      <div class="pl-panel">
        <h3><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="9" r="5.5"/><path d="M8.8 13.5 L7 21 l5-2.8 L17 21 l-1.8-7.5"/></svg>Most viewed</h3>
        <?php foreach ($popular as $pp): ?><?php echo card_blog_popular($pp, $LANG); ?><?php endforeach; ?>
      </div>
    </aside>
  </div>
</div>


<?php require __DIR__ . '/includes/layout/footer-en.php'; ?>
<script src="js/main.js?v=12" defer></script>
</body>
</html>

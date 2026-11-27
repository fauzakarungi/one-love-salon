<?php
require_once __DIR__ . '/includes/config.php';
$posts = array_values(array_filter(read_data('news'), fn($n) => ($n['status'] ?? 'Published') === 'Published'));
usort($posts, fn($a,$b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
$pageTitle='News & Stories'; include __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="wrap"><div class="section-kicker">FROM THE SALON</div><h1>News, tips &<br><em>little love notes.</em></h1><p>Beauty inspiration, salon updates and helpful advice from the One Love team in Fort Portal.</p></div></section>
<section class="wrap section"><div class="blog-grid">
<?php if (!$posts): ?><div class="admin-panel"><h2>Stories are coming soon</h2><p>Check back for hair-care advice, style inspiration, promotions and news from One Love Saloon.</p></div><?php endif; ?>
<?php foreach($posts as $post): ?><article class="blog-card"><?php if(!empty($post['image'])): ?><img src="<?= h($post['image']) ?>" alt="<?= h($post['title']) ?>"><?php endif; ?><div class="blog-card-body"><div class="section-kicker"><?= h(date('d M Y', strtotime($post['created_at'] ?? 'now'))) ?></div><h2><?= h($post['title']) ?></h2><p><?= nl2br(h($post['excerpt'] ?? $post['body'])) ?></p><details><summary>Read full story</summary><p><?= nl2br(h($post['body'])) ?></p></details></div></article><?php endforeach; ?>
</div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
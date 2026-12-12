<?php
$title = 'News Details';
require __DIR__ . '/includes/header.php';
?>
<?php $n = find_by_id(load_data('news'), isset($_GET['id']) ? (int) $_GET['id'] : 0); ?>
<?php if ($n): ?>
    <article class="card">
        <span class="tag"><?= e(nice_date($n['date'])) ?></span>
        <h1><?= e($n['title']) ?></h1>
        <p><?= nl2br(e($n['body'])) ?></p>
    </article>
<?php else: ?>
    <p class="alert error">News item not found.</p>
<?php endif; ?>
<p><a href="news.php">← Back to news</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>

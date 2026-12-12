<?php
$title = 'Event Details';
require __DIR__ . '/includes/header.php';
?>
<?php $ev = find_by_id(load_data('events'), isset($_GET['id']) ? (int) $_GET['id'] : 0); ?>
<?php if ($ev): ?>
    <article class="card">
        <h1><?= e($ev['title']) ?></h1>
        <p>📅 <?= e(nice_date($ev['date'])) ?> at <?= e($ev['time']) ?></p>
        <p>📍 <?= e($ev['location']) ?></p>
        <p><?= nl2br(e($ev['description'])) ?></p>
        <?php if ($ev['date'] >= date('Y-m-d')): ?>
            <a class="btn" href="register.php?event=<?= (int) $ev['id'] ?>">Register now</a>
        <?php else: ?>
            <p><strong>This event has ended.</strong></p>
        <?php endif; ?>
    </article>
<?php else: ?>
    <p class="alert error">Event not found.</p>
<?php endif; ?>
<p><a href="events.php">← Back to events</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>

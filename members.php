<?php
$title = 'Members';
require __DIR__ . '/includes/header.php';
?>
<h1>Club Members</h1>
<input type="search" id="search" placeholder="Search by name, role or department..." aria-label="Search members">
<div class="grid">
    <?php foreach (load_data('members') as $m): ?>
        <article class="card searchable center">
            <div class="avatar"><?= e(preg_match('/./u', $m['name'], $first) ? $first[0] : '') ?></div>
            <h3><?= e($m['name']) ?></h3>
            <span class="tag"><?= e($m['role']) ?></span>
            <p><?= e($m['department']) ?></p>
        </article>
    <?php endforeach; ?>
</div>
<p id="no-results" hidden>No results found.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>

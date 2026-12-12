<?php
$title = 'Activities';
require __DIR__ . '/includes/header.php';
?>
<h1>Our Activities</h1>
<div class="grid">
    <?php
    $activities = [
        '💻' => ['Workshops', 'Hands-on coding sessions.'],
        '🏆' => ['Competitions', 'Hackathons and programming contests.'],
        '🎤' => ['Tech Talks', 'Guest speakers from industry.'],
        '🤝' => ['Volunteering', 'Helping new students get started.'],
        '🚀' => ['Projects', 'Team projects that solve real problems.'],
        '🏭' => ['Field Visits', 'Visits to companies and factories.'],
    ];
    foreach ($activities as $icon => $a): ?>
        <article class="card center">
            <div class="icon"><?= $icon ?></div>
            <h3><?= e($a[0]) ?></h3>
            <p><?= e($a[1]) ?></p>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

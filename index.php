<?php
$title = 'Home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Learn. Build. Share.</h1>
    <p>We are a student club for people who love technology. Join our workshops, talks and competitions.</p>
    <a class="btn" href="register.php">Register for an event</a>
</section>

<h2>Latest News</h2>
<div class="grid">
    <?php foreach (array_slice(latest_news(), 0, 3) as $n) news_card($n); ?>
</div>

<h2>Upcoming Events</h2>
<div class="grid">
    <?php foreach (array_slice(upcoming_events(), 0, 3) as $ev) event_card($ev); ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

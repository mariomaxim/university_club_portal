<?php
$title = 'Events';
require __DIR__ . '/includes/header.php';
?>
<h1>Upcoming Events</h1>
<input type="search" id="search" placeholder="Search by title or location..." aria-label="Search events">
<div class="grid">
    <?php foreach (upcoming_events() as $ev) event_card($ev); ?>
</div>
<p id="no-results" hidden>No results found.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
$title = 'News';
require __DIR__ . '/includes/header.php';
?>
<h1>Club News</h1>
<input type="search" id="search" placeholder="Search news..." aria-label="Search news">
<div class="grid">
    <?php foreach (latest_news() as $n) news_card($n); ?>
</div>
<p id="no-results" hidden>No results found.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>

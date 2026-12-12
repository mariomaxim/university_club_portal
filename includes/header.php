<?php
require_once __DIR__ . '/functions.php';
$current = basename($_SERVER['PHP_SELF']);
$menu = [
    'index.php' => 'Home', 'about.php' => 'About', 'news.php' => 'News',
    'events.php' => 'Events', 'members.php' => 'Members', 'gallery.php' => 'Activities',
    'register.php' => 'Register', 'faq.php' => 'FAQ', 'contact.php' => 'Contact',
    'admin.php' => 'Admin',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e(CLUB_NAME) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/main.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container nav-bar">
        <a class="logo" href="index.php">⚡ <?= e(CLUB_NAME) ?></a>
        <button class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false">☰</button>
        <nav class="menu">
            <?php foreach ($menu as $file => $label): ?>
                <a href="<?= $file ?>"<?= $current === $file ? ' class="active"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main class="container">

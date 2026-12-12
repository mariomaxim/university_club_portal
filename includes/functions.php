<?php
// Shared helper functions used by every page.
session_start();

define('CLUB_NAME', 'Tech Innovators Club');
define('ADMIN_PASSWORD', 'admin123'); // Change this before you deploy.
define('DATA_DIR', __DIR__ . '/../data');
// First line of every data file: stops visitors from reading it in the browser.
define('GUARD', "<?php exit; ?>\n");

// Escape text before printing it inside HTML (prevents XSS).
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Read a collection (news, events, ...). Uses the sample data until it is first saved.
function load_data($name) {
    $file = DATA_DIR . "/$name.php";
    if (!file_exists($file)) {
        $seed = require __DIR__ . '/seed.php';
        return isset($seed[$name]) ? $seed[$name] : [];
    }
    $json = substr(file_get_contents($file), strlen(GUARD));
    $items = json_decode($json, true);
    return is_array($items) ? $items : [];
}

// Save a whole collection. Returns false if the data folder is not writable.
function save_data($name, $items) {
    $json = json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_HEX_TAG);
    return @file_put_contents(DATA_DIR . "/$name.php", GUARD . $json, LOCK_EX) !== false;
}

function next_id($items) {
    $max = 0;
    foreach ($items as $item) {
        $max = max($max, $item['id']);
    }
    return $max + 1;
}

function find_by_id($items, $id) {
    foreach ($items as $item) {
        if ($item['id'] == $id) {
            return $item;
        }
    }
    return null;
}

// Add one new record with an automatic id.
function add_record($name, $record) {
    $items = load_data($name);
    $record = ['id' => next_id($items)] + $record;
    $items[] = $record;
    return save_data($name, $items);
}

// Read a text value sent by a form.
function post($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

function upcoming_events() {
    $today = date('Y-m-d');
    $events = array_filter(load_data('events'), function ($ev) use ($today) {
        return $ev['date'] >= $today;
    });
    usort($events, function ($a, $b) {
        return strcmp($a['date'], $b['date']);
    });
    return $events;
}

function latest_news() {
    $news = load_data('news');
    usort($news, function ($a, $b) {
        return strcmp($b['date'], $a['date']);
    });
    return $news;
}

function nice_date($date) {
    return date('D, j M Y', strtotime($date));
}

// Reusable cards
function event_card($ev) {
    echo '<article class="card searchable">';
    echo '<span class="tag">' . e(nice_date($ev['date'])) . '</span>';
    echo '<h3>' . e($ev['title']) . '</h3>';
    echo '<p>📍 ' . e($ev['location']) . '</p>';
    echo '<a class="btn" href="event-details.php?id=' . (int) $ev['id'] . '">Details</a>';
    echo '</article>';
}

function news_card($n) {
    echo '<article class="card searchable">';
    echo '<span class="tag">' . e(nice_date($n['date'])) . '</span>';
    echo '<h3>' . e($n['title']) . '</h3>';
    echo '<p>' . e($n['summary']) . '</p>';
    echo '<a class="btn" href="news-details.php?id=' . (int) $n['id'] . '">Read more</a>';
    echo '</article>';
}

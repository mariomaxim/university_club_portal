<?php
// Sample data shown on a fresh install. Dates are relative so events stay "upcoming".
$day = function ($offset) {
    return date('Y-m-d', strtotime("$offset days"));
};

return [
    'news' => [
        ['id' => 1, 'title' => 'New members welcome week', 'date' => $day(-3), 'summary' => 'Meet the team and discover our committees.', 'body' => 'Join us for a relaxed week of introductions, demos and sign-ups for every committee.'],
        ['id' => 2, 'title' => 'Our team reached the hackathon final', 'date' => $day(-12), 'summary' => 'Five members built a smart attendance app.', 'body' => 'After 24 hours of coding, our team presented a smart attendance app and reached the final round.'],
        ['id' => 3, 'title' => 'Weekly web study group', 'date' => $day(-20), 'summary' => 'HTML, CSS and JavaScript every week.', 'body' => 'Beginners are welcome. Bring your laptop and your questions.'],
    ],
    'events' => [
        ['id' => 1, 'title' => 'Intro to Web Development', 'date' => $day(7), 'time' => '10:00', 'location' => 'Lab 3', 'description' => 'Build your first web page with HTML and CSS.'],
        ['id' => 2, 'title' => 'Cyber Security Talk', 'date' => $day(14), 'time' => '12:00', 'location' => 'Main Hall', 'description' => 'Learn how to protect your accounts and applications.'],
        ['id' => 3, 'title' => 'One-Day Hackathon', 'date' => $day(28), 'time' => '09:00', 'location' => 'IT Building', 'description' => 'Form a team and build a working idea in one day.'],
    ],
    'members' => [
        ['id' => 1, 'name' => 'Ahmed Hassan', 'role' => 'President', 'department' => 'Information Technology'],
        ['id' => 2, 'name' => 'Sara Ali', 'role' => 'Vice President', 'department' => 'Information Technology'],
        ['id' => 3, 'name' => 'Omar Khaled', 'role' => 'Technical Lead', 'department' => 'Mechatronics'],
        ['id' => 4, 'name' => 'Mariam Adel', 'role' => 'Designer', 'department' => 'Information Technology'],
        ['id' => 5, 'name' => 'Youssef Nabil', 'role' => 'Media', 'department' => 'Energy'],
    ],
    'registrations' => [],
    'messages' => [],
];

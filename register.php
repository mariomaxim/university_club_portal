<?php
$title = 'Event Registration';
require __DIR__ . '/includes/header.php';

$events = upcoming_events();
$errors = [];
$success = false;
$name = post('name');
$email = post('email');
$studentId = post('student_id');
$eventId = (int) (post('event') ?: (isset($_GET['event']) ? $_GET['event'] : 0));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Server-side validation (JavaScript validation can be bypassed).
    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if ($studentId === '') $errors[] = 'Student ID is required.';
    $event = find_by_id($events, $eventId);
    if (!$event) $errors[] = 'Please choose an event.';

    if (!$errors) {
        $success = add_record('registrations', [
            'name' => $name, 'email' => $email, 'student_id' => $studentId,
            'event' => $event['title'], 'date' => date('Y-m-d H:i'),
        ]);
        if ($success) {
            $name = $email = $studentId = '';
            $eventId = 0;
        } else {
            $errors[] = 'Could not save. Check that the data folder is writable.';
        }
    }
}
?>
<h1>Event Registration</h1>
<?php if ($success): ?><p class="alert success">✅ Registration successful! See you at the event.</p><?php endif; ?>
<?php foreach ($errors as $error): ?><p class="alert error"><?= e($error) ?></p><?php endforeach; ?>

<form method="post" action="register.php" class="card form validate" novalidate>
    <label>Full name <input type="text" name="name" value="<?= e($name) ?>" required></label>
    <label>Email <input type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Student ID <input type="text" name="student_id" value="<?= e($studentId) ?>" required></label>
    <label>Event
        <select name="event" required>
            <option value="">-- Choose an event --</option>
            <?php foreach ($events as $ev): ?>
                <option value="<?= (int) $ev['id'] ?>"<?= $eventId === (int) $ev['id'] ? ' selected' : '' ?>><?= e($ev['title']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button class="btn" type="submit">Register</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>

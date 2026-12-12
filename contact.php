<?php
$title = 'Contact';
require __DIR__ . '/includes/header.php';

$errors = [];
$success = false;
$name = post('name');
$email = post('email');
$message = post('message');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if ($message === '') $errors[] = 'Message is required.';

    if (!$errors) {
        $success = add_record('messages', [
            'name' => $name, 'email' => $email, 'message' => $message, 'date' => date('Y-m-d H:i'),
        ]);
        if ($success) {
            $name = $email = $message = '';
        } else {
            $errors[] = 'Could not save. Check that the data folder is writable.';
        }
    }
}
?>
<h1>Contact Us</h1>
<?php if ($success): ?><p class="alert success">✅ Your message was sent.</p><?php endif; ?>
<?php foreach ($errors as $error): ?><p class="alert error"><?= e($error) ?></p><?php endforeach; ?>

<form method="post" action="contact.php" class="card form validate" novalidate>
    <label>Name <input type="text" name="name" value="<?= e($name) ?>" required></label>
    <label>Email <input type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Message <textarea name="message" rows="5" required><?= e($message) ?></textarea></label>
    <button class="btn" type="submit">Send</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>

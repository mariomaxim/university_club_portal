<?php
$title = 'Admin';
require_once __DIR__ . '/includes/functions.php';

// Each type and its form fields: field name => input type
$types = [
    'news'    => ['title' => 'text', 'date' => 'date', 'summary' => 'text', 'body' => 'textarea'],
    'events'  => ['title' => 'text', 'date' => 'date', 'time' => 'time', 'location' => 'text', 'description' => 'textarea'],
    'members' => ['name' => 'text', 'role' => 'text', 'department' => 'text'],
];

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16)); // protects forms against CSRF
}
$token = $_SESSION['token'];
$type = isset($_GET['type']) && isset($types[$_GET['type']]) ? $_GET['type'] : 'news';
$error = '';

// Handle actions before any HTML is printed, so redirects work.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($token, post('token'))) {
    $action = post('action');

    if ($action === 'login') {
        if (hash_equals(ADMIN_PASSWORD, post('password'))) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            header('Location: admin.php');
            exit;
        }
        $error = 'Wrong password.';
    } elseif (!empty($_SESSION['admin'])) {
        if ($action === 'logout') {
            unset($_SESSION['admin']);
            header('Location: admin.php');
            exit;
        }

        $items = load_data($type);
        $id = (int) post('id');

        if ($action === 'delete') {
            $items = array_filter($items, function ($item) use ($id) {
                return $item['id'] != $id;
            });
        } elseif ($action === 'save') {
            $record = ['id' => $id ?: next_id($items)];
            foreach ($types[$type] as $field => $input) {
                $record[$field] = post($field);
                if ($record[$field] === '') $error = 'All fields are required.';
            }
            if ($id) {
                foreach ($items as $i => $item) {
                    if ($item['id'] == $id) $items[$i] = $record;
                }
            } else {
                $items[] = $record;
            }
        }

        if (!$error) {
            if (save_data($type, $items)) {
                header("Location: admin.php?type=$type&done=1");
                exit;
            }
            $error = 'Could not save. Check that the data folder is writable.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<h1>Admin Panel</h1>
<?php if ($error): ?><p class="alert error"><?= e($error) ?></p><?php endif; ?>

<?php if (empty($_SESSION['admin'])): ?>
    <form method="post" class="card form validate" novalidate>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <input type="hidden" name="action" value="login">
        <label>Password <input type="password" name="password" required></label>
        <button class="btn" type="submit">Log in</button>
    </form>
<?php else:
    $editing = find_by_id(load_data($type), isset($_GET['edit']) ? (int) $_GET['edit'] : 0);
?>
    <?php if (isset($_GET['done'])): ?><p class="alert success">✅ Saved.</p><?php endif; ?>
    <div class="tabs">
        <?php foreach (array_keys($types) as $t): ?>
            <a class="btn<?= $t === $type ? '' : ' outline' ?>" href="admin.php?type=<?= $t ?>"><?= ucfirst($t) ?></a>
        <?php endforeach; ?>
        <form method="post">
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <button class="btn danger" name="action" value="logout">Log out</button>
        </form>
    </div>

    <h2><?= $editing ? 'Edit' : 'Add' ?> <?= e($type) ?></h2>
    <form method="post" action="admin.php?type=<?= $type ?>" class="card form validate" novalidate>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $editing ? (int) $editing['id'] : 0 ?>">
        <?php foreach ($types[$type] as $field => $input):
            $value = $error ? post($field) : ($editing ? $editing[$field] : ''); ?>
            <label><?= ucfirst($field) ?>
                <?php if ($input === 'textarea'): ?>
                    <textarea name="<?= $field ?>" rows="4" required><?= e($value) ?></textarea>
                <?php else: ?>
                    <input type="<?= $input ?>" name="<?= $field ?>" value="<?= e($value) ?>" required>
                <?php endif; ?>
            </label>
        <?php endforeach; ?>
        <button class="btn" type="submit">Save</button>
    </form>

    <h2>Current <?= e($type) ?></h2>
    <div class="table-wrap">
        <table>
            <?php foreach (load_data($type) as $item): ?>
                <tr>
                    <td><?= e($type === 'members' ? $item['name'] : $item['title']) ?></td>
                    <td class="actions">
                        <a class="btn outline" href="admin.php?type=<?= $type ?>&edit=<?= (int) $item['id'] ?>">Edit</a>
                        <form method="post" action="admin.php?type=<?= $type ?>" class="confirm-delete">
                            <input type="hidden" name="token" value="<?= e($token) ?>">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <button class="btn danger" name="action" value="delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <?php foreach (['registrations', 'messages'] as $inbox): ?>
        <h2><?= ucfirst($inbox) ?></h2>
        <div class="table-wrap">
            <table>
                <?php foreach (load_data($inbox) as $row): unset($row['id']); ?>
                    <tr><?php foreach ($row as $cell): ?><td><?= e($cell) ?></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

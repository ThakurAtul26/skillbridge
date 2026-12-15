<?php
require_once __DIR__ . '/config/config.php';
require_login();
verify_csrf();

$id = (int)($_POST['id'] ?? 0);
$fromAdmin = is_admin() && ($_POST['from'] ?? '') === 'admin';

if ($fromAdmin) {
    // Admins can moderate any listing.
    $st = db()->prepare('DELETE FROM skills WHERE id=?');
    $st->execute([$id]);
} else {
    $st = db()->prepare('DELETE FROM skills WHERE id=? AND user_id=?');
    $st->execute([$id, $_SESSION['user_id']]);
}

$ok = $st->rowCount() > 0;
flash($ok ? 'Skill deleted.' : 'Listing not found.', $ok ? 'success' : 'error');
redirect($fromAdmin ? 'admin.php' : 'dashboard.php');

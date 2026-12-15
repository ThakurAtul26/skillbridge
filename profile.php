<?php
require_once __DIR__ . '/config/config.php';
require_login();
$uid = (int)$_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name     = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $bio      = trim($_POST['bio'] ?? '');

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100 || mb_strlen($bio) > 500 || mb_strlen($location) > 100) {
        $error = 'Please check the values and try again.';
    } else {
        $st = db()->prepare('UPDATE users SET name=?,location=?,bio=? WHERE id=?');
        $st->execute([$name, $location !== '' ? $location : null, $bio !== '' ? $bio : null, $uid]);
        flash('Profile updated.');
        redirect('profile.php');
    }
}

$u = current_user();
if (!$u) {
    redirect('login.php');
}
$pageTitle = 'My profile';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <span class="eyebrow">Your identity</span>
  <h1>Profile settings</h1>
  <p>Help other learners know who they're connecting with.</p>
</section>
<form class="panel profile-form" method="post">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <label>Name<input name="name" required maxlength="100" value="<?= e($_POST['name'] ?? $u['name']) ?>"></label>
  <label>Email<input value="<?= e($u['email']) ?>" disabled></label>
  <label>Location<input name="location" maxlength="100" value="<?= e($_POST['location'] ?? $u['location']) ?>" placeholder="City or online"></label>
  <label>About me<textarea name="bio" rows="5" maxlength="500" placeholder="Share your interests, experience and learning goals..."><?= e($_POST['bio'] ?? $u['bio']) ?></textarea></label>
  <button class="btn">Save profile</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>

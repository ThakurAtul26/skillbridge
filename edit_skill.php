<?php
require_once __DIR__ . '/config/config.php';
require_login();
$uid = (int)$_SESSION['user_id'];
$id  = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$st = db()->prepare('SELECT * FROM skills WHERE id=? AND user_id=?');
$st->execute([$id, $uid]);
$skill = $st->fetch();
if (!$skill) {
    http_response_code(404);
    exit('Listing not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    [$data, $err] = validate_skill($_POST);
    if ($err) {
        $error = $err;
        $skill = array_merge($skill, $data);
    } else {
        $up = db()->prepare('UPDATE skills SET title=?,description=?,category=?,level=?,type=? WHERE id=? AND user_id=?');
        $up->execute([$data['title'], $data['description'], $data['category'], $data['level'], $data['type'], $id, $uid]);
        flash('Skill updated.');
        redirect('dashboard.php');
    }
}

$pageTitle = 'Edit skill';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <span class="eyebrow">Your listing</span>
  <h1>Edit skill</h1>
</section>
<form class="panel profile-form form-grid" method="post">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= (int)$skill['id'] ?>">
  <?php if ($error): ?><div class="alert error full"><?= e($error) ?></div><?php endif; ?>
  <label class="full">Skill title<input name="title" required minlength="3" maxlength="120" value="<?= e($skill['title']) ?>"></label>
  <label>Category<input name="category" required minlength="2" maxlength="60" value="<?= e($skill['category']) ?>"></label>
  <label>Skill level
    <select name="level">
      <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $l): ?>
        <option <?= $skill['level'] === $l ? 'selected' : '' ?>><?= $l ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Listing type
    <select name="type">
      <option value="offer" <?= $skill['type'] === 'offer' ? 'selected' : '' ?>>I can teach this</option>
      <option value="learn" <?= $skill['type'] === 'learn' ? 'selected' : '' ?>>I want to learn this</option>
    </select>
  </label>
  <label class="full">Description<textarea name="description" required minlength="10" rows="5"><?= e($skill['description']) ?></textarea></label>
  <div class="full"><button class="btn">Save changes</button> <a class="btn btn-outline" href="dashboard.php">Cancel</a></div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>

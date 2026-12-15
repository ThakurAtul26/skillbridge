<?php
require_once __DIR__ . '/config/config.php';
require_login();
$user = current_user();
if (!$user) {
    redirect('login.php');
}
$uid = (int)$user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    [$data, $err] = validate_skill($_POST);
    if ($err) {
        flash($err, 'error');
    } else {
        $st = db()->prepare('INSERT INTO skills(user_id,title,description,category,level,type) VALUES(?,?,?,?,?,?)');
        $st->execute([$uid, $data['title'], $data['description'], $data['category'], $data['level'], $data['type']]);
        flash('Skill added successfully.');
    }
    redirect('dashboard.php');
}

$mine = db()->prepare('SELECT * FROM skills WHERE user_id=? ORDER BY created_at DESC');
$mine->execute([$uid]);
$skills = $mine->fetchAll();

$st = db()->prepare("SELECT COUNT(*) FROM exchange_requests WHERE receiver_id=? AND status='pending'");
$st->execute([$uid]);
$pending = (int)$st->fetchColumn();

$st = db()->prepare("SELECT COUNT(*) FROM exchange_requests WHERE (sender_id=? OR receiver_id=?) AND status='accepted'");
$st->execute([$uid, $uid]);
$accepted = (int)$st->fetchColumn();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <span class="eyebrow">Your workspace</span>
  <h1>Hey, <?= e(explode(' ', $user['name'])[0]) ?> 👋</h1>
  <p>Share your strengths and find people who can teach you something new.</p>
</section>

<div class="stat-grid">
  <div class="stat-card"><strong><?= count($skills) ?></strong><span>Your skill listings</span></div>
  <div class="stat-card"><strong><?= $pending ?></strong><span>Pending requests</span></div>
  <div class="stat-card"><strong><?= $accepted ?></strong><span>Accepted exchanges</span></div>
</div>

<div class="dashboard-layout">
  <section class="panel">
    <div class="section-heading"><div><span class="eyebrow">Contribute</span><h2>Add a skill</h2></div></div>
    <form method="post" class="form-grid">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <label class="full">Skill title<input name="title" required minlength="3" maxlength="120" placeholder="e.g. Java fundamentals"></label>
      <label>Category<input name="category" required minlength="2" maxlength="60" placeholder="Programming"></label>
      <label>Skill level
        <select name="level"><option>Beginner</option><option>Intermediate</option><option>Advanced</option></select>
      </label>
      <label>Listing type
        <select name="type"><option value="offer">I can teach this</option><option value="learn">I want to learn this</option></select>
      </label>
      <label class="full">Description
        <textarea name="description" required minlength="10" rows="4" placeholder="What can you teach or what would you like to learn?"></textarea>
      </label>
      <div class="full"><button class="btn">Publish skill</button></div>
    </form>
  </section>

  <section class="panel">
    <div class="section-heading">
      <div><span class="eyebrow">Your activity</span><h2>Your listings</h2></div>
      <a class="text-link" href="requests.php">Requests →</a>
    </div>
    <?php foreach ($skills as $s): ?>
      <div class="list-row">
        <div>
          <b><?= e($s['title']) ?></b>
          <small><?= e($s['category']) ?> · <?= e($s['level']) ?> · <?= $s['type'] === 'offer' ? 'Teaching' : 'Learning' ?></small>
        </div>
        <div style="display:flex;gap:8px;align-items:center">
          <a class="btn btn-small btn-outline" href="edit_skill.php?id=<?= (int)$s['id'] ?>">Edit</a>
          <form method="post" action="delete_skill.php" data-confirm="Delete this listing?">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
            <button class="icon-button" aria-label="Delete skill">×</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (!$skills): ?><p class="muted">You haven't added any skills yet.</p><?php endif; ?>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

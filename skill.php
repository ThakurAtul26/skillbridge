<?php
require_once __DIR__ . '/config/config.php';

$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare('SELECT s.*,u.name,u.location,u.bio FROM skills s JOIN users u ON u.id=s.user_id WHERE s.id=?');
$st->execute([$id]);
$s = $st->fetch();
if (!$s) {
    http_response_code(404);
    exit('Skill not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    verify_csrf();
    $message = trim($_POST['message'] ?? '');
    $uid = (int)$_SESSION['user_id'];

    if ($uid === (int)$s['user_id']) {
        flash('You cannot request an exchange with your own listing.', 'error');
    } elseif (mb_strlen($message) < 10 || mb_strlen($message) > 2000) {
        flash('Please write between 10 and 2000 characters explaining what you can exchange.', 'error');
    } else {
        $check = db()->prepare("SELECT id FROM exchange_requests WHERE skill_id=? AND sender_id=? AND status IN ('pending','accepted')");
        $check->execute([$id, $uid]);
        if ($check->fetch()) {
            flash('You already have an active request for this listing.', 'error');
        } else {
            $ins = db()->prepare('INSERT INTO exchange_requests(skill_id,sender_id,receiver_id,message) VALUES(?,?,?,?)');
            $ins->execute([$id, $uid, $s['user_id'], $message]);
            flash('Exchange request sent!');
        }
    }
    redirect('skill.php?id=' . $id);
}

$pageTitle = $s['title'];
require __DIR__ . '/includes/header.php';
?>
<div class="detail-layout">
  <article class="panel detail-main">
    <span class="tag"><?= $s['type'] === 'offer' ? 'Can teach' : 'Wants to learn' ?></span>
    <span class="eyebrow"><?= e($s['category']) ?> · <?= e($s['level']) ?></span>
    <h1><?= e($s['title']) ?></h1>
    <p class="detail-description"><?= nl2br(e($s['description'])) ?></p>
    <div class="profile-mini">
      <div class="avatar"><?= e(strtoupper(mb_substr($s['name'], 0, 1))) ?></div>
      <div><b><?= e($s['name']) ?></b><small><?= e($s['location'] ?: 'Location not specified') ?></small></div>
    </div>
    <?php if ($s['bio']): ?><p class="muted"><?= e($s['bio']) ?></p><?php endif; ?>
  </article>

  <aside class="panel request-box">
    <span class="eyebrow">Make a connection</span>
    <h2>Propose an exchange</h2>
    <p class="muted">Tell this member what you can offer in return, or why you'd like to connect.</p>
    <?php if (!logged_in()): ?>
      <a class="btn btn-block" href="login.php">Log in to request</a>
    <?php elseif ((int)$_SESSION['user_id'] === (int)$s['user_id']): ?>
      <p class="muted">This is your listing.</p>
    <?php else: ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Your proposal
          <textarea name="message" required minlength="10" maxlength="2000" rows="6" placeholder="I can help you with... In exchange, I'd love to learn..."></textarea>
        </label>
        <button class="btn btn-block">Send exchange request</button>
      </form>
    <?php endif; ?>
  </aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/config/config.php';
require_login();
$uid = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id     = (int)($_POST['request_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $map    = ['accept' => 'accepted', 'decline' => 'declined', 'cancel' => 'cancelled'];

    if (isset($map[$action])) {
        $status = $map[$action];
        // Receiver may accept/decline; sender may cancel; only while pending.
        $sql = "UPDATE exchange_requests SET status=?
                WHERE id=? AND status='pending'
                AND ((receiver_id=? AND ? IN ('accepted','declined')) OR (sender_id=? AND ?='cancelled'))";
        $st = db()->prepare($sql);
        $st->execute([$status, $id, $uid, $status, $uid, $status]);
        $ok = $st->rowCount() > 0;
        flash($ok ? 'Request updated.' : 'This request can no longer be changed.', $ok ? 'success' : 'error');
    }
    redirect('requests.php');
}

$sql = 'SELECT r.*,s.title,s.category,u1.name sender_name,u2.name receiver_name
        FROM exchange_requests r
        JOIN skills s ON s.id=r.skill_id
        JOIN users u1 ON u1.id=r.sender_id
        JOIN users u2 ON u2.id=r.receiver_id
        WHERE r.sender_id=? OR r.receiver_id=?
        ORDER BY r.created_at DESC';
$st = db()->prepare($sql);
$st->execute([$uid, $uid]);
$requests = $st->fetchAll();

$pageTitle = 'My exchanges';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <span class="eyebrow">Connections</span>
  <h1>My exchange requests</h1>
  <p>Manage proposals and keep track of your learning connections.</p>
</section>

<div class="request-list">
<?php foreach ($requests as $r): $incoming = (int)$r['receiver_id'] === $uid; ?>
  <article class="panel request-item">
    <div class="request-top">
      <div>
        <span class="tag"><?= $incoming ? 'Received' : 'Sent' ?></span>
        <h3><?= e($r['title']) ?></h3>
        <small><?= e($r['category']) ?> · <?= $incoming ? 'From ' . e($r['sender_name']) : 'To ' . e($r['receiver_name']) ?></small>
      </div>
      <span class="status status-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span>
    </div>
    <p><?= nl2br(e($r['message'])) ?></p>
    <small class="muted">Submitted <?= e(date('d M Y', strtotime($r['created_at']))) ?></small>
    <?php if ($r['status'] === 'pending'): ?>
      <div class="action-row">
        <form method="post">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="request_id" value="<?= (int)$r['id'] ?>">
          <?php if ($incoming): ?>
            <button name="action" value="accept" class="btn btn-small">Accept</button>
            <button name="action" value="decline" class="btn btn-small btn-danger">Decline</button>
          <?php else: ?>
            <button name="action" value="cancel" class="btn btn-small btn-outline">Cancel request</button>
          <?php endif; ?>
        </form>
      </div>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
<?php if (!$requests): ?>
  <div class="empty-state">No exchange requests yet. Browse skills and send your first proposal.</div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

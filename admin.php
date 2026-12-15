<?php
require_once __DIR__ . '/config/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id   = (int)($_POST['user_id'] ?? 0);
    $role = (string)($_POST['role'] ?? '');

    if ($id === (int)$_SESSION['user_id']) {
        flash('You cannot change your own role.', 'error');
    } elseif (!in_array($role, ['user', 'admin'], true)) {
        flash('Invalid role.', 'error');
    } else {
        $st = db()->prepare('UPDATE users SET role=? WHERE id=?');
        $st->execute([$role, $id]);
        flash('User role updated.');
    }
    redirect('admin.php');
}

$users = db()->query('SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC')->fetchAll();
$listings = db()->query(
    'SELECT s.id,s.title,s.category,s.type,u.name
     FROM skills s JOIN users u ON u.id=s.user_id
     ORDER BY s.created_at DESC LIMIT 50'
)->fetchAll();
$skillCount   = (int)db()->query('SELECT COUNT(*) FROM skills')->fetchColumn();
$requestCount = (int)db()->query('SELECT COUNT(*) FROM exchange_requests')->fetchColumn();

$pageTitle = 'Admin dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <span class="eyebrow">Administration</span>
  <h1>Community overview</h1>
  <p>Monitor platform activity, manage member roles and moderate listings.</p>
</section>

<div class="stat-grid">
  <div class="stat-card"><strong><?= count($users) ?></strong><span>Members</span></div>
  <div class="stat-card"><strong><?= $skillCount ?></strong><span>Skill listings</span></div>
  <div class="stat-card"><strong><?= $requestCount ?></strong><span>Exchange requests</span></div>
</div>

<section class="panel">
  <h2>Members</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= e($u['name']) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= e($u['role']) ?></td>
          <td><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
          <td>
            <?php if ((int)$u['id'] === (int)$_SESSION['user_id']): ?>
              You
            <?php else: $newRole = $u['role'] === 'admin' ? 'user' : 'admin'; ?>
              <form method="post" data-confirm="Change this member's role to <?= e($newRole) ?>?">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                <input type="hidden" name="role" value="<?= e($newRole) ?>">
                <button class="btn btn-small btn-outline"><?= $newRole === 'admin' ? 'Make admin' : 'Make user' ?></button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section class="panel" style="margin-top:20px">
  <h2>Moderate listings</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Title</th><th>Category</th><th>Type</th><th>Owner</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($listings as $s): ?>
        <tr>
          <td><a class="text-link" href="skill.php?id=<?= (int)$s['id'] ?>"><?= e($s['title']) ?></a></td>
          <td><?= e($s['category']) ?></td>
          <td><?= $s['type'] === 'offer' ? 'Teaching' : 'Learning' ?></td>
          <td><?= e($s['name']) ?></td>
          <td>
            <form method="post" action="delete_skill.php" data-confirm="Delete this listing?">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
              <input type="hidden" name="from" value="admin">
              <button class="btn btn-small btn-danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$listings): ?><tr><td colspan="5" class="muted">No listings yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

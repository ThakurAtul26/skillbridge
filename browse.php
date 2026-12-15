<?php
require_once __DIR__ . '/config/config.php';

$q        = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$type     = ($_GET['type'] ?? 'offer') === 'learn' ? 'learn' : 'offer';

$sql = 'SELECT s.*,u.name,u.location FROM skills s JOIN users u ON u.id=s.user_id WHERE s.type=? AND s.user_id<>?';
$params = [$type, logged_in() ? (int)$_SESSION['user_id'] : 0];

if ($q !== '') {
    // Escape LIKE wildcards so the user's % and _ are treated literally.
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $sql .= ' AND (s.title LIKE ? OR s.description LIKE ? OR s.category LIKE ?)';
    array_push($params, $like, $like, $like);
}
if ($category !== '') {
    $sql .= ' AND s.category=?';
    $params[] = $category;
}
$sql .= ' ORDER BY s.created_at DESC LIMIT 60';

$st = db()->prepare($sql);
$st->execute($params);
$results = $st->fetchAll();
$categories = db()->query('SELECT DISTINCT category FROM skills ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Explore skills';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <span class="eyebrow">Discover your next exchange</span>
  <h1>Find a skill. Find your people.</h1>
  <p>Search the community and connect with someone who knows what you want to learn.</p>
</section>

<form class="search-panel" method="get">
  <input name="q" value="<?= e($q) ?>" placeholder="Search Java, design, communication...">
  <select name="category">
    <option value="">All categories</option>
    <?php foreach ($categories as $c): ?>
      <option <?= $category === $c ? 'selected' : '' ?> value="<?= e($c) ?>"><?= e($c) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="type">
    <option value="offer" <?= $type === 'offer' ? 'selected' : '' ?>>People teaching</option>
    <option value="learn" <?= $type === 'learn' ? 'selected' : '' ?>>People learning</option>
  </select>
  <button class="btn">Search</button>
</form>

<div class="result-line"><?= count($results) ?> result(s)</div>
<div class="skill-grid">
<?php foreach ($results as $s): ?>
  <a class="skill-card" href="skill.php?id=<?= (int)$s['id'] ?>">
    <div class="skill-icon"><?= e(strtoupper(mb_substr($s['category'], 0, 1))) ?></div>
    <span class="tag"><?= $s['type'] === 'offer' ? 'Can teach' : 'Wants to learn' ?></span>
    <h3><?= e($s['title']) ?></h3>
    <p><?= e(mb_strimwidth($s['description'], 0, 120, '…')) ?></p>
    <div class="card-meta"><span><?= e($s['name']) ?></span><span><?= e($s['location'] ?: 'Online') ?></span></div>
    <small><?= e($s['category']) ?> · <?= e($s['level']) ?></small>
  </a>
<?php endforeach; ?>
<?php if (!$results): ?>
  <div class="empty-state">No matching skills found. Try a different keyword or category.</div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

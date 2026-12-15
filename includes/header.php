<?php
$pageTitle = $pageTitle ?? 'SkillBridge';
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | SkillBridge</title>
<link rel="stylesheet" href="assets/css/style.css">
<script defer src="assets/js/app.js"></script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">S</span> SkillBridge</a>
  <button class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
  <nav class="nav-links">
    <a href="browse.php">Explore skills</a>
    <?php if ($user): ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="requests.php">My exchanges</a>
      <a href="profile.php">Profile</a>
      <?php if (is_admin()): ?><a href="admin.php">Admin</a><?php endif; ?>
      <a class="btn btn-small btn-outline" href="logout.php">Log out</a>
    <?php else: ?>
      <a href="login.php">Log in</a><a class="btn btn-small" href="register.php">Join free</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): [$msg,$type]=$_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert <?= e($type) ?>"><?= e($msg) ?></div>
<?php endif; ?>

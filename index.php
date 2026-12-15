<?php
require_once __DIR__.'/config/config.php';
$pageTitle='Learn together';
require __DIR__.'/includes/header.php';
$stats=db()->query("SELECT (SELECT COUNT(*) FROM users WHERE role='user') users, (SELECT COUNT(*) FROM skills) skills, (SELECT COUNT(*) FROM exchange_requests WHERE status='accepted') exchanges")->fetch();
$featured=db()->query("SELECT s.id,s.title,s.category,s.level,s.type,u.name,u.location FROM skills s JOIN users u ON u.id=s.user_id ORDER BY s.created_at DESC LIMIT 6")->fetchAll();
?>
<section class="hero">
 <div class="hero-copy"><span class="eyebrow">A community built on sharing</span>
 <h1>Your next skill is<br><em>one connection away.</em></h1>
 <p>Trade knowledge, not money. Teach something you love and learn something you've always wanted to try.</p>
 <div class="hero-actions"><a class="btn" href="browse.php">Explore skills</a><a class="btn btn-light" href="<?= logged_in()?'dashboard.php':'register.php' ?>">Offer a skill</a></div>
 <div class="hero-proof"><span>✦ <?= (int)$stats['users'] ?> learners</span><span>✦ <?= (int)$stats['skills'] ?> skills listed</span><span>✦ <?= (int)$stats['exchanges'] ?> accepted exchanges</span></div>
 </div>
 <div class="hero-art"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="art-card card-a"><b>JAVA</b><small>Programming</small><span>↗</span></div><div class="art-card card-b"><b>DESIGN</b><small>Creative skills</small><span>✳</span></div><div class="art-card card-c"><b>ENGLISH</b><small>Communication</small><span>文</span></div><div class="art-center">S<span>↔</span></div></div>
</section>
<section class="section"><div class="section-heading"><div><span class="eyebrow">Start exploring</span><h2>Fresh from the community</h2></div><a class="text-link" href="browse.php">View all skills →</a></div>
<div class="skill-grid">
<?php foreach($featured as $s): ?>
<a class="skill-card" href="skill.php?id=<?= (int)$s['id'] ?>"><div class="skill-icon"><?= e(strtoupper(substr($s['category'],0,1))) ?></div><span class="tag"><?= e($s['type']==='offer'?'Can teach':'Wants to learn') ?></span><h3><?= e($s['title']) ?></h3><p><?= e($s['category']) ?> · <?= e($s['level']) ?></p><div class="card-meta"><span><?= e($s['name']) ?></span><span><?= e($s['location'] ?: 'Online') ?></span></div></a>
<?php endforeach; ?>
<?php if(!$featured): ?><div class="empty-state">No skills listed yet. Be the first to add one after joining!</div><?php endif; ?>
</div></section>
<section class="callout"><div><span class="eyebrow">Simple by design</span><h2>Give an hour.<br>Gain a new perspective.</h2><p>SkillBridge helps students connect through practical, peer-to-peer learning.</p></div><a class="btn btn-dark" href="register.php">Create your free account</a></section>
<?php require __DIR__.'/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/config/config.php';
if (logged_in()) {
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name     = trim($_POST['name'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $location = trim($_POST['location'] ?? '');

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($password) < 8 || mb_strlen($location) > 100) {
        $error = 'Enter a valid name and email. Password must be at least 8 characters.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO users(name,email,password,location) VALUES(?,?,?,?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $location !== '' ? $location : null]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)db()->lastInsertId();
            flash('Welcome to SkillBridge! Add your first skill.');
            redirect('dashboard.php');
        } catch (PDOException $ex) {
            $error = $ex->getCode() === '23000' ? 'That email is already registered.' : 'Could not create your account.';
        }
    }
}

$pageTitle = 'Create account';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
  <form class="panel auth-card" method="post">
    <span class="eyebrow">Join the community</span>
    <h1>Create your account</h1>
    <p class="muted">A few details and you're ready to exchange skills.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Full name<input name="name" required minlength="2" maxlength="100" value="<?= e($_POST['name'] ?? '') ?>"></label>
    <label>Email address<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Location <span class="muted">(optional)</span><input name="location" maxlength="100" placeholder="e.g. Indore" value="<?= e($_POST['location'] ?? '') ?>"></label>
    <label>Password<input type="password" name="password" minlength="8" required><small>At least 8 characters.</small></label>
    <button class="btn btn-block">Create account</button>
    <p class="form-foot">Already a member? <a href="login.php">Log in</a></p>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/config/config.php';
if (logged_in()) {
    redirect('dashboard.php');
}

$error = '';
$maxAttempts = 5;
$lockSeconds = 300;
$_SESSION['login_fails'] = $_SESSION['login_fails'] ?? 0;
$_SESSION['login_lock']  = $_SESSION['login_lock'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if ($_SESSION['login_lock'] > time()) {
        $error = 'Too many failed attempts. Please try again in a few minutes.';
    } else {
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $stmt = db()->prepare('SELECT id,password FROM users WHERE email=?');
        $stmt->execute([$email]);
        $u = $stmt->fetch();

        if ($u && password_verify($password, $u['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$u['id'];
            unset($_SESSION['login_fails'], $_SESSION['login_lock']);
            redirect('dashboard.php');
        }

        $_SESSION['login_fails']++;
        if ($_SESSION['login_fails'] >= $maxAttempts) {
            $_SESSION['login_lock']  = time() + $lockSeconds;
            $_SESSION['login_fails'] = 0;
        }
        $error = 'Email or password is incorrect.';
    }
}

$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
  <form class="panel auth-card" method="post">
    <span class="eyebrow">Welcome back</span>
    <h1>Log in</h1>
    <p class="muted">Pick up where your learning journey left off.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Email address<input type="email" name="email" required></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="btn btn-block">Log in</button>
    <p class="form-foot">New here? <a href="register.php">Create an account</a></p>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

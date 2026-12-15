<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'skillbridge');
define('DB_USER', 'root');
define('DB_PASS', '');

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    return $pdo;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function require_login(): void
{
    if (!logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function current_user(): ?array
{
    static $cache = [];
    if (!logged_in()) {
        return null;
    }
    $id = (int)$_SESSION['user_id'];
    if (!array_key_exists($id, $cache)) {
        $stmt = db()->prepare('SELECT id,name,email,bio,location,role,created_at FROM users WHERE id=?');
        $stmt->execute([$id]);
        $cache[$id] = $stmt->fetch() ?: null;
    }
    // Account deleted while session active: log the session out.
    if ($cache[$id] === null) {
        $_SESSION = [];
        return null;
    }
    return $cache[$id];
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = (string)($_POST['csrf'] ?? '');
        if (!hash_equals(csrf_token(), $token)) {
            http_response_code(419);
            exit('Invalid request token. Please go back and retry.');
        }
    }
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = [$message, $type];
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function is_admin(): bool
{
    $user = current_user();
    return $user !== null && $user['role'] === 'admin';
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('Access denied.');
    }
}

/**
 * Validate skill form input (used by dashboard.php and edit_skill.php).
 * Returns [cleanData, errorMessage|null].
 */
function validate_skill(array $in): array
{
    $data = [
        'title'       => trim((string)($in['title'] ?? '')),
        'description' => trim((string)($in['description'] ?? '')),
        'category'    => trim((string)($in['category'] ?? '')),
        'level'       => (string)($in['level'] ?? 'Beginner'),
        'type'        => (string)($in['type'] ?? 'offer'),
    ];
    $bad = mb_strlen($data['title']) < 3 || mb_strlen($data['title']) > 120
        || mb_strlen($data['description']) < 10
        || mb_strlen($data['category']) < 2 || mb_strlen($data['category']) > 60
        || !in_array($data['level'], ['Beginner', 'Intermediate', 'Advanced'], true)
        || !in_array($data['type'], ['offer', 'learn'], true);
    return [$data, $bad ? 'Please complete all fields correctly.' : null];
}

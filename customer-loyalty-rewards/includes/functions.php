<?php
require_once __DIR__ . '/../config/database.php';
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE_URL . $path); exit; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $t = $_POST['csrf'] ?? '';
        if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
            http_response_code(419); exit('Invalid request token. Please go back and retry.');
        }
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('/auth/login.php'); }
function require_admin(): void {
    if (!current_user() || (current_user()['role'] ?? '') !== 'admin') {
        http_response_code(403); exit('Access denied.');
    }
}
function points_balance(int $uid): int {
    $q = db()->prepare("SELECT COALESCE(SUM(points),0) FROM points_transactions WHERE user_id=?");
    $q->execute([$uid]); return (int)$q->fetchColumn();
}
function log_fraud(?int $uid, string $tokenHash, string $reason): void {
    $q = db()->prepare("INSERT INTO fraud_logs(user_id, token_hash, reason, ip_address) VALUES(?,?,?,?)");
    $q->execute([$uid, $tokenHash, $reason, $_SERVER['REMOTE_ADDR'] ?? '']);
}
function audit(?int $adminId, string $action, string $detail=''): void {
    $q = db()->prepare("INSERT INTO audit_logs(admin_id, action, detail) VALUES(?,?,?)");
    $q->execute([$adminId, $action, $detail]);
}
function layout_header(string $title): void { ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($title)?> · <?=e(APP_NAME)?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?=BASE_URL?>/assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark topbar"><div class="container"><a class="navbar-brand fw-bold" href="<?=BASE_URL?>/">✦ Loyalty Rewards</a>
<div class="ms-auto d-flex gap-2 align-items-center">
<?php if(current_user()): ?><span class="text-white-50 small d-none d-sm-inline"><?=e(current_user()['name'])?></span><a class="btn btn-sm btn-outline-light" href="<?=BASE_URL?>/auth/logout.php">Logout</a><?php else: ?><a class="btn btn-sm btn-outline-light" href="<?=BASE_URL?>/auth/login.php">Login</a><?php endif; ?>
<button class="btn btn-sm btn-outline-light" id="themeToggle" type="button" aria-label="Toggle theme"><i class="bi bi-moon-stars"></i></button>
</div></div></nav><main class="container py-4">
<?php }
function layout_footer(): void { ?>
</main><footer class="container py-4 text-center text-secondary small">Customer Loyalty Rewards System · MCA Project</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="<?=BASE_URL?>/assets/js/app.js"></script></body></html>
<?php }

<?php
declare(strict_types=1);
session_start();

const DB_HOST = '127.0.0.1';
const DB_NAME = 'mini_commerce';
const DB_USER = 'root';
const DB_PASS = '';

try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Import database.sql and check config.php.');
}

function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function money($value): string { return '$'.number_format((float)$value, 2); }
function user(): ?array { return $_SESSION['user'] ?? null; }
function is_admin(): bool { return user() && user()['role'] === 'admin'; }
function require_login(): void { if (!user()) { header('Location: account.php?mode=login'); exit; } }
function require_admin(): void { if (!is_admin()) { http_response_code(403); exit('Admin access required.'); } }
function csrf_field(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function check_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('This form expired. Please go back and try again.'); } }
function cart_count(): int { return array_sum($_SESSION['cart'] ?? []); }
function cart_rows(PDO $pdo): array {
    $cart = $_SESSION['cart'] ?? []; if (!$cart) return [];
    $ids = array_map('intval', array_keys($cart)); $marks = implode(',', array_fill(0, count($ids), '?'));
    $q = $pdo->prepare("SELECT * FROM products WHERE active=1 AND id IN ($marks)"); $q->execute($ids);
    $rows = []; foreach ($q as $p) { $p['quantity'] = min((int)$cart[$p['id']], (int)$p['stock']); if ($p['quantity'] > 0) $rows[] = $p; }
    return $rows;
}
function page_start(string $title, string $active=''): void { ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($title) ?> · Common Goods</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/style.css"><script defer src="assets/app.js"></script></head><body>
<div class="announcement">A little more room for the good stuff <span>·</span> Free delivery over $75</div><header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">c.</span><span>common<span class="brand-light">goods</span><small>THINGS FOR EVERYDAY</small></span></a><nav><a class="<?= $active==='shop'?'active':'' ?>" href="index.php">Shop</a><a href="index.php#story">Our approach</a></nav><div class="header-actions"><?php if (user()): ?><a class="account-link" href="orders.php">Hi, <?= e(explode(' ', user()['name'])[0]) ?></a><?php else: ?><a class="account-link" href="account.php?mode=login">Sign in</a><?php endif; ?><a class="bag-link" href="cart.php">Bag <span><?= cart_count() ?></span></a></div></header>
<?php }
function page_end(): void { ?><footer class="footer"><a class="brand footer-brand" href="index.php"><span class="brand-mark">c.</span><span>common<span class="brand-light">goods</span><small>THINGS FOR EVERYDAY</small></span></a><p>Keep the useful things close.</p><span>© <?= date('Y') ?> Common Goods</span></footer></body></html><?php }

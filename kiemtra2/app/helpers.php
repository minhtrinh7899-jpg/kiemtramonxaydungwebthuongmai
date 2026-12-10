<?php
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $controller = 'product', string $action = 'index', array $params = []): string
{
    $query = array_merge(['controller' => $controller, 'action' => $action], $params);
    return BASE_URL . '/index.php?' . http_build_query($query);
}

function money(float|int|string $amount): string
{
    return number_format((float) $amount, 0, ',', '.') . ' đ';
}

function cart_total(array $cart): float
{
    $total = 0;
    foreach ($cart as $item) {
        $total += (float) $item['price'] * (int) $item['quantity'];
    }
    return $total;
}

function cart_count(): int
{
    $count = 0;
    foreach ($_SESSION['cart'] ?? [] as $item) {
        $count += (int) $item['quantity'];
    }
    return $count;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function product_icon(string $name): array
{
    $n = mb_strtolower($name, 'UTF-8');
    $map = [
        ['bàn phím', '⌨️', 'tone-key'],
        ['chuột',    '🖱️', 'tone-mouse'],
        ['tai nghe', '🎧', 'tone-audio'],
        ['màn hình', '🖥️', 'tone-screen'],
        ['usb',      '💾', 'tone-disk'],
    ];
    foreach ($map as [$keyword, $emoji, $tone]) {
        if (str_contains($n, $keyword)) {
            return [$emoji, $tone];
        }
    }
    return ['🛍️', 'tone-key'];
}

/** Thanh các bước: 1 = Giỏ hàng, 2 = Đặt hàng, 3 = Hoàn tất */
function render_steps(int $current): string
{
    $labels = [1 => 'Giỏ hàng', 2 => 'Đặt hàng', 3 => 'Hoàn tất'];
    $html = '<ol class="steps" aria-label="Các bước mua hàng">';
    foreach ($labels as $i => $label) {
        $state = $i < $current ? 'is-done' : ($i === $current ? 'is-current' : '');
        $aria = $i === $current ? ' aria-current="step"' : '';
        $html .= '<li class="step ' . $state . '"' . $aria . '><span class="step-dot">'
            . ($i < $current ? '✓' : $i) . '</span><span class="step-label">' . e($label) . '</span></li>';
    }
    return $html . '</ol>';
}

function asset(string $file): string
{
    $path = __DIR__ . '/../public/assets/' . $file;
    $version = is_file($path) ? filemtime($path) : time();
    return BASE_URL . '/assets/' . $file . '?v=' . $version;
}

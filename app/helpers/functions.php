<?php
declare(strict_types=1);

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');
    return $base . '/' . $path;
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function flash_set(string $key, string $message, string $type = 'info'): void
{
    $_SESSION['flash'][$key] = ['message' => $message, 'type' => $type];
}

function flash_get(string $key): ?array
{
    if (!isset($_SESSION['flash'][$key])) return null;
    $val = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $val;
}

function request_string(string $key, int $maxLen = 255): string
{
    $v = trim((string)($_POST[$key] ?? ''));
    if (mb_strlen($v) > $maxLen) $v = mb_substr($v, 0, $maxLen);
    return $v;
}

function request_int(string $key, int $default = 0): int
{
    $v = $_POST[$key] ?? $default;
    if (!is_numeric($v)) return $default;
    return (int)$v;
}

function format_money($amount): string
{
    return number_format((float)$amount, 2);
}


function status_badge(string $status): string
{
    $status = strtolower($status);
    $label = ucfirst($status);

    $class = 'badge-muted';
    if ($status === 'pending') $class = 'badge-warning';
    if ($status === 'preparing') $class = 'badge-info';
    if ($status === 'ready') $class = 'badge-success';
    if ($status === 'completed') $class = 'badge-dark';

    return '<span class="badge ' . e($class) . '">' . e($label) . '</span>';
}

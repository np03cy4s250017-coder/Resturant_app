<?php
declare(strict_types=1);

function csrf_init(): void
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

function csrf_token(): string
{
    return (string)($_SESSION['csrf_token'] ?? '');
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    $token = (string)($_POST['csrf_token'] ?? '');
    return hash_equals(csrf_token(), $token);
}

function csrf_require(): void
{
    if (!csrf_verify()) {
        flash_set('global', 'Security token mismatch. Please try again.', 'danger');
        redirect('index.php');
    }
}

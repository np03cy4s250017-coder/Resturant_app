<?php
declare(strict_types=1);

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user']);
}

function is_admin(): bool
{
    return is_logged_in() && (($_SESSION['user']['role'] ?? '') === 'admin');
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash_set('global', 'Please login to continue.', 'warning');
        redirect('index.php?url=login');
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        flash_set('global', 'Admin access required.', 'danger');
        redirect('index.php?url=login');
    }
}

<?php
declare(strict_types=1);

define('APP_NAME', 'Restaurant App');

// Debug mode: true shows errors; false hides errors and logs (simple production behavior)
define('APP_DEBUG', false);

if (!defined('BASE_URL')) {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $dir = str_replace('\\', '/', dirname($scriptName)); // e.g. /restaurant_app/public
    $dir = rtrim($dir, '/');

    // If this file is accessed in weird ways, fallback to empty
    if ($dir === '.' || $dir === '') {
        $dir = '';
    }
    define('BASE_URL', $dir);
}

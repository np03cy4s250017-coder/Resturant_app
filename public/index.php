<?php
declare(strict_types=1);

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../config/database.php';

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/helpers/auth.php';
require __DIR__ . '/../app/helpers/csrf.php';

require __DIR__ . '/../app/core/Database.php';
require __DIR__ . '/../app/core/View.php';
require __DIR__ . '/../app/core/Router.php';

require __DIR__ . '/../app/models/User.php';
require __DIR__ . '/../app/models/Category.php';
require __DIR__ . '/../app/models/MenuItem.php';
require __DIR__ . '/../app/models/Order.php';

require __DIR__ . '/../app/controllers/HomeController.php';
require __DIR__ . '/../app/controllers/AuthController.php';
require __DIR__ . '/../app/controllers/CartController.php';
require __DIR__ . '/../app/controllers/CustomerOrdersController.php';
require __DIR__ . '/../app/controllers/AdminDashboardController.php';
require __DIR__ . '/../app/controllers/AdminMenuController.php';
require __DIR__ . '/../app/controllers/AdminOrdersController.php';

$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $secure,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

csrf_init();


if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', __DIR__ . '/../storage_errors.log');
}


$db = new App\Core\Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);

App\Core\View::init([
    'base_url' => BASE_URL,
    'app_name' => APP_NAME,
]);

$router = new App\Core\Router();


$router->get('', [App\Controllers\HomeController::class, 'index']);
$router->get('search', [App\Controllers\HomeController::class, 'search']);

$router->get('login', [App\Controllers\AuthController::class, 'loginForm']);
$router->post('login', [App\Controllers\AuthController::class, 'login']);

$router->get('register', [App\Controllers\AuthController::class, 'registerForm']);
$router->post('register', [App\Controllers\AuthController::class, 'register']);

$router->post('logout', [App\Controllers\AuthController::class, 'logout']);

$router->get('cart', [App\Controllers\CartController::class, 'view']);
$router->post('cart/add', [App\Controllers\CartController::class, 'add']);
$router->post('cart/update', [App\Controllers\CartController::class, 'update']);
$router->post('cart/remove', [App\Controllers\CartController::class, 'remove']);
$router->post('cart/checkout', [App\Controllers\CartController::class, 'checkout']);

$router->get('my-orders', [App\Controllers\CustomerOrdersController::class, 'index']);
$router->get('my-orders/view', [App\Controllers\CustomerOrdersController::class, 'details']);


$router->get('admin', [App\Controllers\AdminDashboardController::class, 'index']);

$router->get('admin/menu', [App\Controllers\AdminMenuController::class, 'list']);
$router->get('admin/menu/create', [App\Controllers\AdminMenuController::class, 'createForm']);
$router->post('admin/menu/create', [App\Controllers\AdminMenuController::class, 'create']);
$router->get('admin/menu/edit', [App\Controllers\AdminMenuController::class, 'editForm']);
$router->post('admin/menu/edit', [App\Controllers\AdminMenuController::class, 'edit']);
$router->post('admin/menu/delete', [App\Controllers\AdminMenuController::class, 'delete']);
$router->post('admin/menu/toggle', [App\Controllers\AdminMenuController::class, 'toggle']);

$router->get('admin/orders', [App\Controllers\AdminOrdersController::class, 'list']);
$router->get('admin/orders/view', [App\Controllers\AdminOrdersController::class, 'details']);
$router->post('admin/orders/status', [App\Controllers\AdminOrdersController::class, 'updateStatus']);

$router->dispatch();

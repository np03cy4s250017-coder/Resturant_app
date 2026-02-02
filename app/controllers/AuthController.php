<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\User;

class AuthController
{
    public function loginForm(): void
    {
        View::render('auth/login');
    }

    public function registerForm(): void
    {
        View::render('auth/register');
    }

    public function login(): void
    {
        global $db;

        if (!is_post()) redirect('index.php?url=login');
        csrf_require();

        $email = strtolower(request_string('email', 150));
        $password = (string)($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            flash_set('global', 'Email and password are required.', 'warning');
            redirect('index.php?url=login');
        }

        $user = User::findByEmail($db, $email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            flash_set('global', 'Invalid login details.', 'danger');
            redirect('index.php?url=login');
        }

        // session hardening
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'name' => (string)$user['name'],
            'email' => (string)$user['email'],
            'role' => (string)$user['role'],
        ];

        flash_set('global', 'Welcome back, ' . $user['name'] . '!', 'success');

        if (($user['role'] ?? '') === 'admin') {
            redirect('index.php?url=admin');
        }
        redirect('index.php');
    }

    public function register(): void
    {
        global $db;

        if (!is_post()) redirect('index.php?url=register');
        csrf_require();

        $name = request_string('name', 120);
        $email = strtolower(request_string('email', 150));
        $password = (string)($_POST['password'] ?? '');

        if ($name === '' || $email === '' || $password === '') {
            flash_set('global', 'All fields are required.', 'warning');
            redirect('index.php?url=register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_set('global', 'Please enter a valid email address.', 'warning');
            redirect('index.php?url=register');
        }

        if (strlen($password) < 6) {
            flash_set('global', 'Password must be at least 6 characters.', 'warning');
            redirect('index.php?url=register');
        }

        $exists = User::findByEmail($db, $email);
        if ($exists) {
            flash_set('global', 'Email already registered. Please login.', 'warning');
            redirect('index.php?url=login');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        User::createCustomer($db, $name, $email, $hash);

        flash_set('global', 'Registration successful. Please login.', 'success');
        redirect('index.php?url=login');
    }

    public function logout(): void
    {
        if (!is_logged_in()) redirect('index.php');

        // logout should be POST to include CSRF; allow GET fallback for local
        if (is_post()) {
            csrf_require();
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();

        redirect('index.php');
    }
}

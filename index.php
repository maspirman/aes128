<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

define('BASE_PATH', __DIR__);

// Autoload helpers, models, controllers
spl_autoload_register(function (string $class): void {
    $dirs = ['helpers', 'models', 'controllers'];
    foreach ($dirs as $dir) {
        $file = BASE_PATH . "/{$dir}/{$class}.php";
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

Session::start();

$router = new Router();

// Auth routes
$router->get('/login',  'AuthController', 'loginForm');
$router->post('/login', 'AuthController', 'login');
$router->get('/logout', 'AuthController', 'logout');

// Dashboard
$router->get('/',          'DashboardController', 'index');
$router->get('/dashboard', 'DashboardController', 'index');

// File management
$router->get('/files',                'FileController', 'index');
$router->get('/files/download',       'FileController', 'downloadEncrypted');
$router->post('/files/upload',        'FileController', 'upload');
$router->post('/files/delete',        'FileController', 'delete');

// Encryption
$router->get('/encrypt',       'EncryptionController', 'encryptForm');
$router->post('/encrypt',      'EncryptionController', 'encrypt');
$router->get('/decrypt',       'EncryptionController', 'decryptForm');
$router->post('/decrypt',      'EncryptionController', 'decrypt');
$router->get('/download',      'EncryptionController', 'download');

// Profile
$router->get('/profile',           'ProfileController', 'index');
$router->post('/profile/password', 'ProfileController', 'changePassword');

// User management (Admin)
$router->get('/users',               'UserController', 'index');
$router->post('/users/store',        'UserController', 'store');
$router->post('/users/role',         'UserController', 'updateRole');
$router->post('/users/delete',       'UserController', 'delete');
$router->post('/users/reset-password', 'UserController', 'resetPassword');

// Activity
$router->get('/activity', 'ActivityController', 'index');

// Pengujian
$router->get('/pengujian',             'PengujianController', 'index');
$router->post('/pengujian/run',        'PengujianController', 'run');
$router->get('/pengujian/performance', 'PengujianController', 'performance');
$router->get('/pengujian/report',      'PengujianController', 'report');

$uri    = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($uri, $method);

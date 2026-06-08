<?php

class BaseController
{
    protected array $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../config/app.php';
    }

    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $config = $this->config;
        $pageTitle = $data['pageTitle'] ?? 'Dashboard';
        $currentPage = $data['currentPage'] ?? '';

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . "/../views/{$view}.php";
        require __DIR__ . '/../views/layouts/footer.php';
    }

    protected function viewPlain(string $view, array $data = []): void
    {
        extract($data);
        $config = $this->config;
        require __DIR__ . "/../views/{$view}.php";
    }

    protected function redirect(string $path): void
    {
        $baseUrl = rtrim($this->config['base_url'], '/');
        header("Location: {$baseUrl}{$path}");
        exit;
    }

    protected function requireAuth(): void
    {
        if (!Session::isLoggedIn()) {
            Session::flash('error', 'Silakan login terlebih dahulu.');
            $this->redirect('/login');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();

        if (Session::userRole() !== 'Admin') {
            Session::flash('error', 'Akses ditolak. Hanya Admin yang dapat mengakses fitur ini.');
            $this->redirect('/dashboard');
        }
    }

    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function validateCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!CSRF::validate($token)) {
            Session::flash('error', 'Token CSRF tidak valid. Silakan coba lagi.');
            return false;
        }
        return true;
    }
}

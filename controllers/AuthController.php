<?php

class AuthController extends BaseController
{
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    public function loginForm(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/dashboard');
        }

        $this->viewPlain('auth/login', [
            'error' => Session::flash('error'),
            'success' => Session::flash('success'),
        ]);
    }

    public function login(): void
    {
        if (!$this->validateCsrf()) {
            $this->redirect('/login');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            Session::flash('error', 'Username dan password wajib diisi.');
            $this->redirect('/login');
        }

        $user = $this->userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            Session::flash('error', 'Username atau password salah.');
            $this->redirect('/login');
        }

        Session::set('user_id', $user['id']);
        Session::set('user_nama', $user['nama']);
        Session::set('user_username', $user['username']);
        Session::set('user_role', $user['role']);

        Session::flash('success', 'Selamat datang, ' . $user['nama'] . '!');
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        Session::destroy();
        Session::start();
        Session::flash('success', 'Anda telah logout.');
        $this->redirect('/login');
    }
}

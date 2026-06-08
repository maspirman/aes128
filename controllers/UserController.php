<?php

class UserController extends BaseController
{
    private User $userModel;
    private ActivityLog $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->userModel   = new User();
        $this->activityLog = new ActivityLog();
    }

    public function index(): void
    {
        $this->requireAdmin();

        $this->view('users/index', [
            'pageTitle'   => 'Manajemen User',
            'currentPage' => 'users',
            'users'       => $this->userModel->getAll(),
            'success'     => Session::flash('success'),
            'error'       => Session::flash('error'),
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();

        if (!$this->validateCsrf()) {
            $this->redirect('/users');
        }

        $nama     = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role     = $_POST['role'] ?? 'Peneliti';

        if ($nama === '' || $username === '' || $password === '') {
            Session::flash('error', 'Nama, username, dan password wajib diisi.');
            $this->redirect('/users');
        }

        if (strlen($nama) > 100) {
            Session::flash('error', 'Nama maksimal 100 karakter.');
            $this->redirect('/users');
        }

        if (strlen($username) > 50 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            Session::flash('error', 'Username hanya boleh huruf, angka, dan underscore (max 50 karakter).');
            $this->redirect('/users');
        }

        if (strlen($password) < 6) {
            Session::flash('error', 'Password minimal 6 karakter.');
            $this->redirect('/users');
        }

        if (!in_array($role, ['Admin', 'Peneliti'], true)) {
            Session::flash('error', 'Role tidak valid.');
            $this->redirect('/users');
        }

        if ($this->userModel->usernameExists($username)) {
            Session::flash('error', 'Username sudah digunakan.');
            $this->redirect('/users');
        }

        $userId = $this->userModel->create([
            'nama'     => $nama,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => $role,
        ]);

        $this->activityLog->create(
            Session::userId(),
            'Manajemen User',
            "Tambah user: {$username} ({$role}, ID: {$userId})"
        );

        Session::flash('success', "User \"{$username}\" berhasil ditambahkan sebagai {$role}.");
        $this->redirect('/users');
    }

    public function updateRole(): void
    {
        $this->requireAdmin();

        if (!$this->validateCsrf()) {
            $this->redirect('/users');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $role   = $_POST['role'] ?? '';

        $user = $this->userModel->findById($userId);
        if (!$user) {
            Session::flash('error', 'User tidak ditemukan.');
            $this->redirect('/users');
        }

        if (!in_array($role, ['Admin', 'Peneliti'], true)) {
            Session::flash('error', 'Role tidak valid.');
            $this->redirect('/users');
        }

        if ($user['role'] === 'Admin' && $role === 'Peneliti' && $this->userModel->countByRole('Admin') <= 1) {
            Session::flash('error', 'Tidak dapat mengubah role admin terakhir.');
            $this->redirect('/users');
        }

        $oldRole = $user['role'];
        $this->userModel->updateRole($userId, $role);

        $this->activityLog->create(
            Session::userId(),
            'Manajemen User',
            "Ubah role user @{$user['username']}: {$oldRole} → {$role}"
        );

        Session::flash('success', "Role user \"{$user['username']}\" diubah menjadi {$role}.");
        $this->redirect('/users');
    }

    public function delete(): void
    {
        $this->requireAdmin();

        if (!$this->validateCsrf()) {
            $this->redirect('/users');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $user   = $this->userModel->findById($userId);

        if (!$user) {
            Session::flash('error', 'User tidak ditemukan.');
            $this->redirect('/users');
        }

        if ($userId === Session::userId()) {
            Session::flash('error', 'Tidak dapat menghapus akun sendiri.');
            $this->redirect('/users');
        }

        if ($user['role'] === 'Admin' && $this->userModel->countByRole('Admin') <= 1) {
            Session::flash('error', 'Tidak dapat menghapus admin terakhir.');
            $this->redirect('/users');
        }

        $this->userModel->delete($userId);

        $this->activityLog->create(
            Session::userId(),
            'Manajemen User',
            "Hapus user: @{$user['username']} ({$user['role']})"
        );

        Session::flash('success', "User \"{$user['username']}\" berhasil dihapus.");
        $this->redirect('/users');
    }

    public function resetPassword(): void
    {
        $this->requireAdmin();

        if (!$this->validateCsrf()) {
            $this->redirect('/users');
        }

        $userId      = (int) ($_POST['user_id'] ?? 0);
        $newPassword = $_POST['password'] ?? '';

        $user = $this->userModel->findById($userId);
        if (!$user) {
            Session::flash('error', 'User tidak ditemukan.');
            $this->redirect('/users');
        }

        if (strlen($newPassword) < 6) {
            Session::flash('error', 'Password baru minimal 6 karakter.');
            $this->redirect('/users');
        }

        $this->userModel->updatePassword($userId, password_hash($newPassword, PASSWORD_DEFAULT));

        $this->activityLog->create(
            Session::userId(),
            'Manajemen User',
            "Reset password user @{$user['username']}"
        );

        Session::flash('success', "Password user \"{$user['username']}\" berhasil direset.");
        $this->redirect('/users');
    }
}

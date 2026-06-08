<?php

class ProfileController extends BaseController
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
        $this->requireAuth();

        $user = $this->userModel->findById((int) Session::userId());

        $this->view('profile/index', [
            'pageTitle'   => 'Profil & Password',
            'currentPage' => 'profile',
            'user'        => $user,
            'success'     => Session::flash('success'),
            'error'       => Session::flash('error'),
        ]);
    }

    public function changePassword(): void
    {
        $this->requireAuth();

        if (!$this->validateCsrf()) {
            $this->redirect('/profile');
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            Session::flash('error', 'Semua field password wajib diisi.');
            $this->redirect('/profile');
        }

        if (strlen($newPassword) < 6) {
            Session::flash('error', 'Password baru minimal 6 karakter.');
            $this->redirect('/profile');
        }

        if ($newPassword !== $confirmPassword) {
            Session::flash('error', 'Konfirmasi password tidak cocok.');
            $this->redirect('/profile');
        }

        $user = $this->userModel->findById((int) Session::userId());
        if (!$user || !password_verify($currentPassword, $user['password'])) {
            Session::flash('error', 'Password lama tidak sesuai.');
            $this->redirect('/profile');
        }

        $this->userModel->updatePassword((int) $user['id'], password_hash($newPassword, PASSWORD_DEFAULT));

        $this->activityLog->create(
            (int) $user['id'],
            'Manajemen User',
            "Ganti password akun sendiri (@{$user['username']})"
        );

        Session::flash('success', 'Password berhasil diubah.');
        $this->redirect('/profile');
    }
}

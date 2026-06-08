<?php

class DashboardController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();

        $fileModel      = new FileModel();
        $encryptionLog  = new EncryptionLog();
        $activityLog    = new ActivityLog();

        $totalFiles       = $fileModel->countAll();
        $totalEncrypted   = $fileModel->countByStatus('encrypted');
        $totalDecrypted   = $fileModel->countByStatus('decrypted');
        $totalActivities  = $activityLog->countAll();

        $encryptStats  = $encryptionLog->getMonthlyEncryptionStats();
        $decryptStats  = $encryptionLog->getMonthlyDecryptionStats();

        $encryptLabels = array_column($encryptStats, 'bulan');
        $encryptData   = array_column($encryptStats, 'total');
        $decryptLabels = array_column($decryptStats, 'bulan');
        $decryptData   = array_column($decryptStats, 'total');

        $recentActivities = $activityLog->getAll(10);

        $this->view('dashboard/index', [
            'pageTitle'        => 'Dashboard',
            'currentPage'      => 'dashboard',
            'totalFiles'       => $totalFiles,
            'totalEncrypted'   => $totalEncrypted,
            'totalDecrypted'   => $totalDecrypted,
            'totalActivities'  => $totalActivities,
            'encryptLabels'    => json_encode($encryptLabels),
            'encryptData'      => json_encode($encryptData),
            'decryptLabels'    => json_encode($decryptLabels),
            'decryptData'      => json_encode($decryptData),
            'recentActivities' => $recentActivities,
        ]);
    }
}

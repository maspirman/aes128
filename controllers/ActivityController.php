<?php

class ActivityController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();

        $activityLog = new ActivityLog();
        $activities  = $activityLog->getAll(200);

        $this->view('activity/index', [
            'pageTitle'   => 'Riwayat Aktivitas',
            'currentPage' => 'activity',
            'activities'  => $activities,
        ]);
    }
}

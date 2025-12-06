<?php

namespace App\Controllers;

use App\Models\RejectionModel;
use App\Models\BatchModel;
use App\Models\MesinModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $rejectionModel = new RejectionModel();
        $batchModel = new BatchModel();
        $mesinModel = new MesinModel();

        // Data untuk grafik - gunakan method khusus untuk dashboard
        $rejectionByType = $rejectionModel->getRejectionByTypeForDashboard();
        $rejectionByShift = $rejectionModel->getRejectionByShiftForDashboard();

        $data = [
            'title' => 'Dashboard',
            'totalBatches' => $batchModel->countAll(),
            'totalMesin' => $mesinModel->where('status', 'active')->countAllResults(),
            'totalRejection' => $rejectionModel->countAll(),
            'rejectionByType' => $rejectionByType,
            'rejectionByShift' => $rejectionByShift
        ];

        return view('dashboard/index', $data);
    }
}
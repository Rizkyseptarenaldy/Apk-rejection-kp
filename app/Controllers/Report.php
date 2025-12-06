<?php

namespace App\Controllers;

use App\Models\RejectionModel;
use App\Models\BatchModel;
use App\Models\MesinModel;

class Report extends BaseController
{
    protected $rejectionModel;
    protected $batchModel;
    protected $mesinModel;

    public function __construct()
    {
        $this->rejectionModel = new RejectionModel();
        $this->batchModel = new BatchModel();
        $this->mesinModel = new MesinModel();
    }

    public function index()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');
        $mesinId = $this->request->getGet('mesin_id');

        // Get rejections dengan relations
        $rejections = $this->rejectionModel->getWithRelations()
                                        ->where('rejection.tanggal_rejection >=', $startDate)
                                        ->where('rejection.tanggal_rejection <=', $endDate);

        if ($mesinId) {
            $rejections = $rejections->where('rejection.mesin_id', $mesinId);
        }

        // Data untuk grafik - gunakan method yang sudah ada di model
        $rejectionByDate = $this->rejectionModel->getRejectionByDate($startDate, $endDate);
        // New aggregation: by date and hour
        $rejectionByDateHour = $this->rejectionModel->getRejectionByDateHour($startDate, $endDate);
        $rejectionByMesin = $this->rejectionModel->getRejectionByMesin($startDate, $endDate);
        $rejectionByType = $this->rejectionModel->getRejectionByType($startDate, $endDate);
        $rejectionByShift = $this->rejectionModel->getRejectionByShift($startDate, $endDate);

        // Get mesin untuk dropdown filter
        $mesinList = $this->mesinModel->where('status', 'active')->findAll();

        $data = [
            'title' => 'Laporan Rejection',
            'rejections' => $rejections->findAll(),
            'rejectionByDate' => $rejectionByDate,
            'rejectionByDateHour' => $rejectionByDateHour,
            'rejectionByMesin' => $rejectionByMesin,
            'rejectionByType' => $rejectionByType,
            'rejectionByShift' => $rejectionByShift,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'mesinId' => $mesinId,
            'mesinList' => $mesinList
        ];

        return view('report/index', $data);
    }

    public function export()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');
        $mesinId = $this->request->getGet('mesin_id');

        $rejections = $this->rejectionModel->getWithRelations()
                                        ->where('rejection.tanggal_rejection >=', $startDate)
                                        ->where('rejection.tanggal_rejection <=', $endDate);

        if ($mesinId) {
            $rejections = $rejections->where('rejection.mesin_id', $mesinId);
        }

        $data = [
            'rejections' => $rejections->findAll(),
            'startDate' => $startDate,
            'endDate' => $endDate
        ];

        return view('report/export', $data);
    }
}
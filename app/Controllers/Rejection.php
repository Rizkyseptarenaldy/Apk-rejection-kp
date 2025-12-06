<?php

namespace App\Controllers;

use App\Models\RejectionModel;
use App\Models\BatchModel;
use App\Models\MesinModel;
use App\Models\RejectionApprovalLogModel;

class Rejection extends BaseController
{
    protected $rejectionModel;
    protected $batchModel;
    protected $mesinModel;
    protected $approvalLogModel;

    public function __construct()
    {
        $this->rejectionModel = new RejectionModel();
        $this->batchModel = new BatchModel();
        $this->mesinModel = new MesinModel();
        $this->approvalLogModel = new RejectionApprovalLogModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $perPage = 10;

        $rejections = $this->rejectionModel->getWithRelations();
        
        if ($search) {
            $rejections = $rejections->search($search);
        }

        $data = [
            'title' => 'Data Rejection',
            'rejections' => $rejections->paginate($perPage),
            'pager' => $this->rejectionModel->pager,
            'search' => $search
        ];

        return view('rejection/index', $data);
    }

    public function create()
    {
        if (strtolower($this->request->getMethod()) === 'post') {
            $data = [
                'batch_id' => $this->request->getPost('batch_id'),
                'mesin_id' => $this->request->getPost('mesin_id'),
                'shift' => $this->request->getPost('shift'),
                'tanggal_rejection' => $this->request->getPost('tanggal_rejection'),
                'jam_rejection' => $this->request->getPost('jam_rejection'),
                'jenis_rejection' => $this->request->getPost('jenis_rejection'),
                'quantity' => $this->request->getPost('quantity'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'status' => 'open',
                'reported_by' => session()->get('user_id')
            ];

            if ($this->rejectionModel->save($data)) {
                return redirect()->to('/rejection')->with('success', 'Data rejection berhasil ditambahkan');
            } else {
                return redirect()->back()->withInput()->with('errors', $this->rejectionModel->errors());
            }
        }

        $batches = $this->batchModel->findAll();
        $mesin = $this->mesinModel->where('status', 'active')->findAll();

        return view('rejection/create', [
            'title' => 'Tambah Rejection',
            'batches' => $batches,
            'mesin' => $mesin
        ]);
    }

    public function approve($id)
    {
        $rejection = $this->rejectionModel->getWithRelations()->where('rejection.id', $id)->first();
        
        if (!$rejection) {
            return redirect()->to('/rejection')->with('error', 'Data rejection tidak ditemukan');
        }

        if (strtolower($this->request->getMethod()) === 'post') {
            log_message('debug', '=== REJECTION APPROVE START ===');
            log_message('debug', 'Rejection ID: ' . $id);
            
            $action = $this->request->getPost('action');
            $notes = $this->request->getPost('notes');
            
            log_message('debug', 'Action: ' . $action);
            log_message('debug', 'Notes: ' . $notes);
            
            // Validate action
            if (empty($action)) {
                log_message('error', 'Action is empty');
                return redirect()->back()->withInput()->with('error', 'Action harus dipilih');
            }

            // Map action to status
            $statusMap = [
                'approve' => 'resolved',
                'review' => 'in_progress',
                'reject' => 'open'
            ];

            if (!isset($statusMap[$action])) {
                log_message('error', 'Invalid action: ' . $action);
                return redirect()->back()->withInput()->with('error', 'Action tidak valid');
            }

            $status = $statusMap[$action];
            $userId = session()->get('user_id');
            
            log_message('debug', 'New status: ' . $status);
            log_message('debug', 'User ID: ' . $userId);
            
            try {
                // Update rejection status
                $updateResult = $this->rejectionModel->update($id, [
                    'status' => $status,
                    'approved_by' => $userId
                ]);
                
                log_message('debug', 'Update result: ' . ($updateResult ? 'true' : 'false'));
                
                if ($this->rejectionModel->errors()) {
                    log_message('error', 'Rejection update errors: ' . json_encode($this->rejectionModel->errors()));
                    return redirect()->back()->withInput()->with('error', 'Gagal update rejection: ' . implode(', ', $this->rejectionModel->errors()));
                }

                // Log approval action
                $logResult = $this->approvalLogModel->save([
                    'rejection_id' => $id,
                    'action' => $action,
                    'notes' => $notes,
                    'action_by' => $userId
                ]);
                
                log_message('debug', 'Log save result: ' . ($logResult ? 'true' : 'false'));
                
                if (!$logResult && $this->approvalLogModel->errors()) {
                    log_message('error', 'Approval log errors: ' . json_encode($this->approvalLogModel->errors()));
                    return redirect()->back()->withInput()->with('error', 'Gagal simpan approval log: ' . implode(', ', $this->approvalLogModel->errors()));
                }
                
                log_message('debug', 'Approval successful for rejection ' . $id);
                return redirect()->to('/rejection')->with('success', 'Rejection berhasil di-' . $action);
                
            } catch (\Exception $e) {
                log_message('error', 'Exception during approval: ' . $e->getMessage());
                return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
            }
        }

        return view('rejection/approve', [
            'title' => 'Approve Rejection',
            'rejection' => $rejection
        ]);
    }

    public function logs($rejectionId)
    {
        $logs = $this->approvalLogModel->getWithRelations()
                                    ->where('rejection_id', $rejectionId)
                                    ->orderBy('created_at', 'DESC')
                                    ->findAll();

        return view('rejection/logs', [
            'title' => 'Approval Logs',
            'logs' => $logs
        ]);
    }
}
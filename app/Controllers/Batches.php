<?php

namespace App\Controllers;

use App\Models\BatchModel;
use App\Models\MesinModel;

class Batches extends BaseController
{
    protected $batchModel;
    protected $mesinModel;
    protected $batchMesinModel;

    public function __construct()
    {
        $this->batchModel = new BatchModel();
        $this->mesinModel = new MesinModel();
        $this->batchMesinModel = new \App\Models\BatchMesinModel();
        $this->checkRole(['admin', 'staff_produksi', 'manager_produksi']);
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $perPage = 10;

        $batches = $this->batchModel->getWithAllMesin();
        
        if ($search) {
            $batches = $batches->search($search);
        }

        $data = [
            'title' => 'Master Data Batches',
            'batches' => $batches->paginate($perPage),
            'pager' => $this->batchModel->pager,
            'search' => $search
        ];

        return view('batches/index', $data);
    }

    public function create()
    {
        log_message('debug', 'BATCH CREATE START - Method: ' . $this->request->getMethod());
        if (strtolower($this->request->getMethod()) === 'post') {
            log_message('debug', 'BATCH CREATE - POST data: ' . print_r($this->request->getPost(), true));
            $mesinInput = $this->request->getPost('mesin_id');

            // Support both single value and array from multi-select
            $mesinIds = is_array($mesinInput) ? array_values(array_filter($mesinInput)) : ($mesinInput ? [ $mesinInput ] : []);

            // Use first mesin id as primary mesin_id (DB batches.mesin_id is NOT NULL)
            $primaryMesinId = count($mesinIds) ? $mesinIds[0] : null;

            $data = [
                'kode_batch' => $this->request->getPost('kode_batch'),
                'nama_produk' => $this->request->getPost('nama_produk'),
                'mesin_id' => $primaryMesinId,
                'target_produksi' => $this->request->getPost('target_produksi'),
                'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
                'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
                'status' => $this->request->getPost('status'),
                'created_by' => session()->get('user_id')
            ];

            if ($this->batchModel->save($data)) {
                $batchId = $this->batchModel->getInsertID();

                // Save pivot records (batch_mesin)
                if ($batchId && count($mesinIds)) {
                    foreach ($mesinIds as $mid) {
                        $this->batchMesinModel->insert([
                            'batch_id' => $batchId,
                            'mesin_id' => $mid
                        ]);
                    }
                }

                return redirect()->to('/batches')->with('success', 'Batch berhasil ditambahkan');
            } else {
                return redirect()->back()->withInput()->with('errors', $this->batchModel->errors());
            }
        }

        $mesin = $this->mesinModel->where('status', 'active')->findAll();

        return view('batches/create', [
            'title' => 'Tambah Batch',
            'mesin' => $mesin
        ]);
    }

    public function edit($id)
    {
        $batch = $this->batchModel->find($id);
        
        if (!$batch) {
            return redirect()->to('/batches')->with('error', 'Batch tidak ditemukan');
        }

        log_message('debug', 'BATCH EDIT START - Method: ' . $this->request->getMethod());
        if (strtolower($this->request->getMethod()) === 'post') {
            log_message('debug', 'BATCH EDIT - POST data: ' . print_r($this->request->getPost(), true));

            $mesinInput = $this->request->getPost('mesin_id');
            $mesinIds = is_array($mesinInput) ? array_values(array_filter($mesinInput)) : ($mesinInput ? [ $mesinInput ] : []);
            $primaryMesinId = count($mesinIds) ? $mesinIds[0] : null;

            $data = [
                'kode_batch' => $this->request->getPost('kode_batch'),
                'nama_produk' => $this->request->getPost('nama_produk'),
                'mesin_id' => $primaryMesinId,
                'target_produksi' => $this->request->getPost('target_produksi'),
                'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
                'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
                'status' => $this->request->getPost('status')
            ];

            if ($this->batchModel->update($id, $data)) {
                // Update pivot: remove existing and insert new
                $this->batchMesinModel->where('batch_id', $id)->delete();
                if (count($mesinIds)) {
                    foreach ($mesinIds as $mid) {
                        $this->batchMesinModel->insert([
                            'batch_id' => $id,
                            'mesin_id' => $mid
                        ]);
                    }
                }

                return redirect()->to('/batches')->with('success', 'Batch berhasil diupdate');
            } else {
                return redirect()->back()->withInput()->with('errors', $this->batchModel->errors());
            }
        }

        $mesin = $this->mesinModel->where('status', 'active')->findAll();

        // Get selected mesin ids from pivot
        $selectedMesin = $this->batchMesinModel->where('batch_id', $id)->findColumn('mesin_id');

        return view('batches/edit', [
            'title' => 'Edit Batch',
            'batch' => $batch,
            'mesin' => $mesin,
            'selectedMesin' => $selectedMesin
        ]);
    }

    public function delete($id)
    {
        try {
            if ($this->batchModel->delete($id)) {
                return redirect()->to('/batches')->with('success', 'Batch berhasil dihapus');
            } else {
                return redirect()->to('/batches')->with('error', 'Gagal menghapus batch');
            }
        } catch (\Exception $e) {
            $message = $e->getMessage();
            // Check if it's a foreign key constraint error
            if (strpos($message, 'foreign key constraint') !== false || strpos($message, 'FOREIGN KEY') !== false) {
                log_message('debug', 'DELETE BATCH - FK Constraint error: ' . $message);
                return redirect()->to('/batches')->with('error', 'Tidak dapat menghapus batch. Batch masih direferensikan oleh rejection atau data lain. Hapus data terkait terlebih dahulu.');
            } else {
                log_message('error', 'DELETE BATCH - Exception: ' . $message);
                return redirect()->to('/batches')->with('error', 'Terjadi kesalahan: ' . $message);
            }
        }
    }
}
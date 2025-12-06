<?php

namespace App\Controllers;

use App\Models\MesinModel;

class Mesin extends BaseController
{
    protected $mesinModel;

    public function __construct()
    {
        $this->mesinModel = new MesinModel();
        $this->checkRole(['admin', 'staff_produksi', 'manager_produksi']);
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $perPage = 10;

        $mesin = $this->mesinModel->getWithCreator();
        
        if ($search) {
            $mesin = $mesin->search($search);
        }

        $data = [
            'title' => 'Master Data Mesin',
            'mesin' => $mesin->paginate($perPage),
            'pager' => $this->mesinModel->pager,
            'search' => $search
        ];

        return view('mesin/index', $data);
    }

    public function create()
    {
        log_message('debug', 'MESIN CREATE START - Method: ' . $this->request->getMethod());
        if (strtolower($this->request->getMethod()) === 'post') {
            log_message('debug', 'MESIN CREATE - POST data: ' . print_r($this->request->getPost(), true));
            $data = [
                'kode_mesin' => $this->request->getPost('kode_mesin'),
                'nama_mesin' => $this->request->getPost('nama_mesin'),
                'lokasi' => $this->request->getPost('lokasi'),
                'status' => $this->request->getPost('status'),
                'kapasitas_produksi' => $this->request->getPost('kapasitas_produksi'),
                'created_by' => session()->get('user_id')
            ];

            if ($this->mesinModel->save($data)) {
                return redirect()->to('/mesin')->with('success', 'Mesin berhasil ditambahkan');
            } else {
                return redirect()->back()->withInput()->with('errors', $this->mesinModel->errors());
            }
        }

        return view('mesin/create', ['title' => 'Tambah Mesin']);
    }

    public function edit($id)
    {
        $mesin = $this->mesinModel->find($id);
        
        if (!$mesin) {
            return redirect()->to('/mesin')->with('error', 'Mesin tidak ditemukan');
        }

        log_message('debug', 'MESIN EDIT START - Method: ' . $this->request->getMethod());
        if (strtolower($this->request->getMethod()) === 'post') {
            log_message('debug', 'MESIN EDIT - POST data: ' . print_r($this->request->getPost(), true));
            $data = [
                'kode_mesin' => $this->request->getPost('kode_mesin'),
                'nama_mesin' => $this->request->getPost('nama_mesin'),
                'lokasi' => $this->request->getPost('lokasi'),
                'status' => $this->request->getPost('status'),
                'kapasitas_produksi' => $this->request->getPost('kapasitas_produksi')
            ];

            if ($this->mesinModel->update($id, $data)) {
                return redirect()->to('/mesin')->with('success', 'Mesin berhasil diupdate');
            } else {
                return redirect()->back()->withInput()->with('errors', $this->mesinModel->errors());
            }
        }

        return view('mesin/edit', [
            'title' => 'Edit Mesin',
            'mesin' => $mesin
        ]);
    }

    public function delete($id)
    {
        try {
            if ($this->mesinModel->delete($id)) {
                return redirect()->to('/mesin')->with('success', 'Mesin berhasil dihapus');
            } else {
                return redirect()->to('/mesin')->with('error', 'Gagal menghapus mesin');
            }
        } catch (\Exception $e) {
            $message = $e->getMessage();
            // Check if it's a foreign key constraint error
            if (strpos($message, 'foreign key constraint') !== false || strpos($message, 'FOREIGN KEY') !== false) {
                log_message('debug', 'DELETE MESIN - FK Constraint error: ' . $message);
                return redirect()->to('/mesin')->with('error', 'Tidak dapat menghapus mesin. Mesin masih direferensikan oleh batches atau data lain. Hapus data terkait terlebih dahulu.');
            } else {
                log_message('error', 'DELETE MESIN - Exception: ' . $message);
                return redirect()->to('/mesin')->with('error', 'Terjadi kesalahan: ' . $message);
            }
        }
    }
}
<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class Users extends BaseController
{
    use ResponseTrait;

    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->checkRole(['admin']);
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $perPage = 10;

        $users = $this->userModel;
        
        if ($search) {
            $users = $users->search($search);
        }

        $data = [
            'title' => 'Manajemen Users',
            'users' => $users->paginate($perPage),
            'pager' => $users->pager,
            'search' => $search
        ];

        return view('users/index', $data);
    }

    public function create()
    {
        log_message('debug', 'CREATE USER START - Method: ' . $this->request->getMethod());
        if (strtolower($this->request->getMethod()) === 'post') {
            log_message('debug', 'CREATE USER - POST data: ' . print_r($this->request->getPost(), true));
            
            // Use model validation rules for create
            $rules = $this->userModel->validationRules;

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = [
                'username' => $this->request->getPost('username'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'role' => $this->request->getPost('role'),
                'nama_lengkap' => $this->request->getPost('nama_lengkap'),
                'email' => $this->request->getPost('email'),
                'is_active' => $this->request->getPost('is_active') ? 1 : 0
            ];

            log_message('debug', 'CREATE USER - Data to save: ' . print_r($data, true));

            try {
                if ($this->userModel->save($data)) {
                    log_message('debug', 'CREATE USER - Success');
                    return redirect()->to('/users')->with('success', 'User berhasil ditambahkan');
                } else {
                    $errors = $this->userModel->errors();
                    log_message('debug', 'CREATE USER - Validation errors: ' . print_r($errors, true));
                    return redirect()->back()->withInput()->with('errors', $errors);
                }
            } catch (\Exception $e) {
                log_message('error', 'CREATE USER - Exception: ' . $e->getMessage());
                return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        return view('users/create', ['title' => 'Tambah User']);
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User tidak ditemukan');
        }

        log_message('debug', 'EDIT USER START - Method: ' . $this->request->getMethod() . ' - ID: ' . $id);
        if (strtolower($this->request->getMethod()) === 'post') {
            log_message('debug', 'EDIT USER - POST data: ' . print_r($this->request->getPost(), true));
            
            // Build validation rules for edit: allow empty password and
            // do not apply is_unique for username if unchanged.
            $rules = $this->userModel->validationRules;

            // Adjust username rule: remove is_unique if username unchanged
            $postedUsername = $this->request->getPost('username');
            if ($postedUsername === $user['username']) {
                // remove is_unique part
                $rules['username'] = 'required|min_length[3]|max_length[50]';
            }

            // Allow password to be empty on edit
            $rules['password'] = 'permit_empty|min_length[6]';

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = [
                'username' => $postedUsername,
                'role' => $this->request->getPost('role'),
                'nama_lengkap' => $this->request->getPost('nama_lengkap'),
                'email' => $this->request->getPost('email'),
                'is_active' => $this->request->getPost('is_active') ? 1 : 0
            ];

            // Update password hanya jika diisi
            $password = $this->request->getPost('password');
            if (!empty($password)) {
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
                log_message('debug', 'EDIT USER - Password will be updated');
            }

            log_message('debug', 'EDIT USER - Data to update: ' . print_r($data, true));

            try {
                // Gunakan save() dengan primary key untuk update
                if ($this->userModel->update($id, $data)) {
                    log_message('debug', 'EDIT USER - Success');
                    return redirect()->to('/users')->with('success', 'User berhasil diupdate');
                } else {
                    $errors = $this->userModel->errors();
                    log_message('debug', 'EDIT USER - Validation errors: ' . print_r($errors, true));
                    return redirect()->back()->withInput()->with('errors', $errors);
                }
            } catch (\Exception $e) {
                log_message('error', 'EDIT USER - Exception: ' . $e->getMessage());
                return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        return view('users/edit', [
            'title' => 'Edit User',
            'user' => $user
        ]);
    }

    public function delete($id)
    {
        try {
            if ($this->userModel->delete($id)) {
                return redirect()->to('/users')->with('success', 'User berhasil dihapus');
            } else {
                return redirect()->to('/users')->with('error', 'Gagal menghapus user');
            }
        } catch (\Exception $e) {
            $message = $e->getMessage();
            // Check if it's a foreign key constraint error
            if (strpos($message, 'foreign key constraint') !== false || strpos($message, 'FOREIGN KEY') !== false) {
                log_message('debug', 'DELETE USER - FK Constraint error: ' . $message);
                return redirect()->to('/users')->with('error', 'Tidak dapat menghapus user. User masih direferensikan oleh data lain (batches, mesin, dll). Hapus data terkait terlebih dahulu.');
            } else {
                log_message('error', 'DELETE USER - Exception: ' . $message);
                return redirect()->to('/users')->with('error', 'Terjadi kesalahan: ' . $message);
            }
        }
    }
}
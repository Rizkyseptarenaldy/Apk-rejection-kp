<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'role', 'nama_lengkap', 'email', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username,id,{id}]',
        'password' => 'permit_empty|min_length[6]',
        'role' => 'required|in_list[admin,staff_produksi,manager_produksi,qa]',
        'nama_lengkap' => 'required|max_length[100]',
        'email' => 'permit_empty|valid_email'
    ];

    protected $validationMessages = [
        'username' => [
            'required' => 'Username harus diisi',
            'min_length' => 'Username minimal 3 karakter',
            'max_length' => 'Username maksimal 50 karakter',
            'is_unique' => 'Username sudah digunakan'
        ],
        'password' => [
            'min_length' => 'Password minimal 6 karakter'
        ],
        'role' => [
            'required' => 'Role harus dipilih',
            'in_list' => 'Role tidak valid'
        ],
        'nama_lengkap' => [
            'required' => 'Nama lengkap harus diisi',
            'max_length' => 'Nama lengkap maksimal 100 karakter'
        ],
        'email' => [
            'valid_email' => 'Format email tidak valid'
        ]
    ];

    public function search($keyword)
    {
        return $this->like('username', $keyword)
                    ->orLike('nama_lengkap', $keyword)
                    ->orLike('email', $keyword)
                    ->orLike('role', $keyword);
    }

    // Method untuk update dengan validation khusus
    public function updateUser($id, $data)
    {
        // Untuk update, kita perlu exclude current user dari unique check
        $this->validationRules['username'] = "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]";
        
        return $this->update($id, $data);
    }
}
<?php

namespace App\Models;

use CodeIgniter\Model;

class MesinModel extends Model
{
    protected $table = 'mesin';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kode_mesin', 'nama_mesin', 'lokasi', 'status', 'kapasitas_produksi', 'created_by'];
    protected $useTimestamps = true;

    public function search($keyword)
    {
        return $this->like('kode_mesin', $keyword)
                    ->orLike('nama_mesin', $keyword)
                    ->orLike('lokasi', $keyword);
    }

    public function getWithCreator()
    {
        return $this->select('mesin.*, users.nama_lengkap as creator')
                    ->join('users', 'users.id = mesin.created_by');
    }
}
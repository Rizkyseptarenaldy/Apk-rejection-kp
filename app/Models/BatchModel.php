<?php

namespace App\Models;

use CodeIgniter\Model;

class BatchModel extends Model
{
    protected $table = 'batches';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kode_batch', 'nama_produk', 'mesin_id', 'target_produksi', 'tanggal_mulai', 'tanggal_selesai', 'status', 'created_by'];
    protected $useTimestamps = true;

    public function search($keyword)
    {
        return $this->like('kode_batch', $keyword)
                    ->orLike('nama_produk', $keyword);
    }

    public function getWithRelations()
    {
        return $this->select('batches.*, mesin.nama_mesin, users.nama_lengkap as creator')
                    ->join('mesin', 'mesin.id = batches.mesin_id')
                    ->join('users', 'users.id = batches.created_by');
    }

    /**
     * Get batches with all related mesin from pivot table (batch_mesin).
     * Returns batches with concatenated mesin names.
     */
    public function getWithAllMesin()
    {
        // Concatenate mesin kode and lokasi for display (e.g. "MS-234 - Packing")
        return $this->select("batches.*, 
                              GROUP_CONCAT(CONCAT(mesin.kode_mesin, ' - ', IFNULL(mesin.lokasi, '-')) SEPARATOR ', ') as all_mesin_lokasi,
                              users.nama_lengkap as creator")
                    ->join('users', 'users.id = batches.created_by')
                    ->join('batch_mesin', 'batch_mesin.batch_id = batches.id', 'left')
                    ->join('mesin', 'mesin.id = batch_mesin.mesin_id', 'left')
                    ->groupBy('batches.id')
                    ->orderBy('batches.id', 'DESC');
    }
}
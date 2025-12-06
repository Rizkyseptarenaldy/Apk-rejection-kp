<?php

namespace App\Models;

use CodeIgniter\Model;

class RejectionModel extends Model
{
    protected $table = 'rejection';
    protected $primaryKey = 'id';
    protected $allowedFields = ['batch_id', 'mesin_id', 'shift', 'tanggal_rejection', 'jam_rejection', 'jenis_rejection', 'quantity', 'deskripsi', 'status', 'reported_by', 'approved_by'];
    // Enable timestamps for created_at and updated_at tracking
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function search($keyword)
    {
        return $this->like('jenis_rejection', $keyword)
                    ->orLike('deskripsi', $keyword);
    }

    public function getWithRelations()
    {
        return $this->select('rejection.*, batches.kode_batch, batches.nama_produk, mesin.nama_mesin, reporter.nama_lengkap as reporter_name, approver.nama_lengkap as approver_name')
                    ->join('batches', 'batches.id = rejection.batch_id')
                    ->join('mesin', 'mesin.id = rejection.mesin_id')
                    ->join('users as reporter', 'reporter.id = rejection.reported_by')
                    ->join('users as approver', 'approver.id = rejection.approved_by', 'left');
    }

    // Method untuk report - TAMBAHKAN SEMUA METHOD INI
    public function getRejectionByDate($startDate, $endDate)
    {
        return $this->select('tanggal_rejection, SUM(quantity) as total')
                   ->where('tanggal_rejection >=', $startDate)
                   ->where('tanggal_rejection <=', $endDate)
                   ->groupBy('tanggal_rejection')
                   ->findAll();
    }

    /**
     * Get rejection aggregated by date and hour (jam).
     * Returns rows with 'tanggal_jam' and 'total' fields.
     */
    public function getRejectionByDateHour($startDate, $endDate)
    {
        // Use CONCAT to combine date and hour (format: YYYY-MM-DD HH:00)
        return $this->select("CONCAT(tanggal_rejection, ' ', LPAD(HOUR(jam_rejection),2,'0'), ':00') as tanggal_jam, SUM(quantity) as total")
                   ->where('tanggal_rejection >=', $startDate)
                   ->where('tanggal_rejection <=', $endDate)
                   ->groupBy("tanggal_rejection, HOUR(jam_rejection)")
                   ->orderBy('tanggal_rejection', 'ASC')
                   ->orderBy('HOUR(jam_rejection)', 'ASC')
                   ->findAll();
    }

    public function getRejectionByMesin($startDate, $endDate)
    {
        return $this->select('mesin.nama_mesin, SUM(rejection.quantity) as total')
                   ->join('mesin', 'mesin.id = rejection.mesin_id')
                   ->where('tanggal_rejection >=', $startDate)
                   ->where('tanggal_rejection <=', $endDate)
                   ->groupBy('rejection.mesin_id, mesin.nama_mesin')
                   ->findAll();
    }

    public function getRejectionByType($startDate = null, $endDate = null)
    {
        $builder = $this->select('jenis_rejection, COUNT(*) as total')
                       ->groupBy('jenis_rejection');
        
        if ($startDate && $endDate) {
            $builder->where('tanggal_rejection >=', $startDate)
                   ->where('tanggal_rejection <=', $endDate);
        }
        
        return $builder->findAll();
    }

    public function getRejectionByShift($startDate = null, $endDate = null)
    {
        $builder = $this->select('shift, COUNT(*) as total')
                       ->groupBy('shift');
        
        if ($startDate && $endDate) {
            $builder->where('tanggal_rejection >=', $startDate)
                   ->where('tanggal_rejection <=', $endDate);
        }
        
        return $builder->findAll();
    }

    // Method untuk dashboard (tanpa filter tanggal)
    public function getRejectionByTypeForDashboard()
    {
        return $this->select('jenis_rejection, COUNT(*) as total')
                   ->groupBy('jenis_rejection')
                   ->findAll();
    }

    public function getRejectionByShiftForDashboard()
    {
        return $this->select('shift, COUNT(*) as total')
                   ->groupBy('shift')
                   ->findAll();
    }
}
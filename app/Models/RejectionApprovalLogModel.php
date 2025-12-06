<?php

namespace App\Models;

use CodeIgniter\Model;

class RejectionApprovalLogModel extends Model
{
    protected $table = 'rejection_approval_log';
    protected $primaryKey = 'id';
    protected $allowedFields = ['rejection_id', 'action', 'notes', 'action_by'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    public function getWithRelations()
    {
        return $this->select('rejection_approval_log.*, users.nama_lengkap as action_by_name')
                    ->join('users', 'users.id = rejection_approval_log.action_by');
    }
}
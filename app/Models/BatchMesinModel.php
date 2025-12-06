<?php

namespace App\Models;

use CodeIgniter\Model;

class BatchMesinModel extends Model
{
    protected $table = 'batch_mesin';
    protected $primaryKey = 'id';
    protected $allowedFields = ['batch_id', 'mesin_id'];
    protected $useTimestamps = false;
}

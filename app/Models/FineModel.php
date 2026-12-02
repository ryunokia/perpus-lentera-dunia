<?php

namespace App\Models;

use CodeIgniter\Model;

class FineModel extends Model
{
    protected $table            = 'fines';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['peminjaman_id', 'hari_terlambat', 'jumlah_denda', 'status_bayar'];
    protected $useTimestamps    = true;
    protected $createdField     = 'dibuat_pada';
    protected $updatedField     = '';
}
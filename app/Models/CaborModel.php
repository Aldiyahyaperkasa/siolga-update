<?php

namespace App\Models;

use CodeIgniter\Model;

class CaborModel extends Model
{
    protected $table            = 'cabor';       // tabel di database
    protected $primaryKey       = 'id_cabor';    // primary key

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    // Kolom yang boleh diisi
    protected $allowedFields    = [
        'kode_cabor',
        'nama_cabor',
        'jenis',
        'created_at'
    ];

    // created_at sudah otomatis di DB, jadi tidak perlu timestamps update
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

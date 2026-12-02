<?php

namespace App\Models;

use CodeIgniter\Model;

class AtletModel extends Model
{
    protected $table            = 'atlet';
    protected $primaryKey       = 'id_atlet';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'nama_lengkap',
        'gender',
        'tanggal_lahir',
        'umur',
        'id_cabor',
        'nomor_tanding',
        'level',
        'jenjang',
        'nama_sekolah',
        'alamat_sekolah',
        'created_at'
    ];

    protected $useTimestamps = false;

    // otomatis hitung umur sebelum insert/update
    protected $beforeInsert = ['hitungUmur'];
    protected $beforeUpdate = ['hitungUmur'];

    protected function hitungUmur(array $data)
    {
        if (!empty($data['data']['tanggal_lahir'])) {
            $dob = new \DateTime($data['data']['tanggal_lahir']);
            $today = new \DateTime();
            $data['data']['umur'] = $today->diff($dob)->y;
        }
        return $data;
    }
}

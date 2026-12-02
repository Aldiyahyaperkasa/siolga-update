<?php
namespace App\Models;

use CodeIgniter\Model;

class SaranaPrasaranaModel extends Model
{
    protected $table = 'sarana_prasarana';
    protected $primaryKey = 'id_sarana';
    protected $allowedFields = [
        'nama_fasilitas',
        'tipe_fasilitas',
        'lokasi',
        'kepemilikan',
        'gambar',
        'created_at'
    ];
}

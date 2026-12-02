<?php
namespace App\Models;

use CodeIgniter\Model;

class ClubModel extends Model
{
    protected $table = 'club';
    protected $primaryKey = 'id_club';
    protected $allowedFields = [
        'nama_club',
        'email',
        'tempat_latihan',
        'no_telepon',
        'website',
        'tanggal_berdiri',
        'alamat',
        'nama_pemilik',
        'nama_manajer',
        'nama_pelatih',
        'id_cabor_utama',
        'jumlah_anggota_aktif',
        'jumlah_pelatih',
        'jumlah_tim',
        'created_at'
    ];
}

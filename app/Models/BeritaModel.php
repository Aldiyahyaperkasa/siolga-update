<?php
namespace App\Models;

use CodeIgniter\Model;

class BeritaModel extends Model
{
    protected $table = 'berita';
    protected $primaryKey = 'id_berita';
    protected $allowedFields = [
        'judul', 'isi_berita', 'gambar',
        'tanggal_publish', 'penulis', 'id_penulis',
        'id_cabor', 'status', 'url_eksternal', 'sumber'
    ];
    protected $useTimestamps = true; // aktifkan auto isi created_at & updated_at
}

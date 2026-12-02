<?php
namespace App\Models;

use CodeIgniter\Model;

class PrestasiModel extends Model
{
    protected $table = 'prestasi';
    protected $primaryKey = 'id_prestasi';
    protected $allowedFields = [
        'deskripsi', 'lokasi', 'foto', 'level', 'id_cabor'
    ];
}

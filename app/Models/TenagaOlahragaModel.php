<?php

namespace App\Models;

use CodeIgniter\Model;

class TenagaOlahragaModel extends Model
{
    protected $table            = 'tenaga_olahraga';
    protected $primaryKey       = 'id_tenaga';
    protected $allowedFields    = [
        'nama_lengkap',
        'gender',
        'tanggal_lahir',
        'umur',
        'level',
        'id_cabor',
        'asal',
        'posisi',
        'sertifikat'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // kosongkan biar CI tidak cari kolom updated_at


    // Ambil semua pelatih + join cabor
    public function getPelatih()
    {
        return $this->select('tenaga_olahraga.*, cabor.nama_cabor')
                    ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
                    ->where('posisi', 'Pelatih')
                    ->orderBy('tenaga_olahraga.id_tenaga', 'DESC')
                    ->findAll();
    }

    public function getAsistenPelatih()
    {
        return $this->select('tenaga_olahraga.*, cabor.nama_cabor')
                    ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
                    ->where('posisi', 'Asisten Pelatih')
                    ->orderBy('tenaga_olahraga.id_tenaga', 'DESC')
                    ->findAll();
    }

    public function getWasitJuri()
    {
        return $this->select('tenaga_olahraga.*, cabor.nama_cabor')
                    ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
                    ->where('posisi', 'Wasit/Juri')
                    ->orderBy('tenaga_olahraga.id_tenaga', 'DESC')
                    ->findAll();
    }

    public function getFisioterapis()
    {
        return $this->select('tenaga_olahraga.*, cabor.nama_cabor')
                    ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
                    ->where('posisi', 'Fisioterapis')
                    ->orderBy('tenaga_olahraga.id_tenaga', 'DESC')
                    ->findAll();
    }

    public function getPemanduBakat()
    {
        return $this->select('tenaga_olahraga.*, cabor.nama_cabor')
                    ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
                    ->where('posisi', 'Pemandu Bakat')
                    ->orderBy('tenaga_olahraga.id_tenaga', 'DESC')
                    ->findAll();
    }

}

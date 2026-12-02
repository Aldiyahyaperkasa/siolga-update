<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\PrestasiModel;
use App\Models\CaborModel;

class PrestasiController extends BaseController
{
    protected $prestasiModel;
    protected $caborModel;

    public function __construct()
    {
        $this->prestasiModel = new PrestasiModel();
        $this->caborModel    = new CaborModel();
    }

    public function index()
    {
        // Ambil input search & filter
        $search      = $this->request->getGet('search');
        $caborFilter = $this->request->getGet('cabor');

        // Query dasar (superadmin melihat semua data)
        $query = $this->prestasiModel
            ->select('
                prestasi.*,
                cabor.nama_cabor,
                cabor.kode_cabor
            ')
            ->join('cabor', 'cabor.id_cabor = prestasi.id_cabor', 'left')
            ->orderBy('prestasi.id_prestasi', 'DESC');

        // Filter pencarian
        if (!empty($search)) {
            $query->groupStart()
                  ->like('prestasi.deskripsi', $search)
                  ->orLike('prestasi.lokasi', $search)
                  ->groupEnd();
        }

        // Filter cabor
        if (!empty($caborFilter)) {
            $query->where('prestasi.id_cabor', $caborFilter);
        }

        // Pagination
        $perPage    = 10;
        $prestasi   = $query->paginate($perPage, 'prestasi');
        $pager      = $query->pager;

        // Kirim ke view
        $data = [
            'title'       => 'Data Prestasi',
            'prestasi'    => $prestasi,
            'pager'       => $pager,
            'search'      => $search,
            'caborFilter' => $caborFilter,
            'caborList'   => $this->caborModel->findAll(),
        ];

        return view('superadmin/prestasi/index', $data);
    }
}

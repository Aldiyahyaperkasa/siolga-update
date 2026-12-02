<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\AtletModel;
use App\Models\CaborModel;

class AtletController extends BaseController
{
    protected $atletModel;
    protected $caborModel;

    public function __construct()
    {
        $this->atletModel = new AtletModel();
        $this->caborModel = new CaborModel();
    }

    public function index()
    {
        // Ambil input filter
        $search   = $this->request->getGet('search');
        $cabor    = $this->request->getGet('cabor');
        $jenjang  = $this->request->getGet('jenjang');

        // Query builder untuk superadmin (lihat semua data)
        $query = $this->atletModel
            ->select('
                atlet.*,
                cabor.kode_cabor,
                cabor.nama_cabor
            ')
            ->join('cabor', 'cabor.id_cabor = atlet.id_cabor', 'left');

        // Filter searching
        if (!empty($search)) {
            $query->groupStart()
                ->like('atlet.nama_lengkap', $search)
                ->orLike('atlet.sekolah', $search)
                ->orLike('atlet.level', $search)
                ->groupEnd();
        }

        // Filter cabor
        if (!empty($cabor)) {
            $query->where('atlet.id_cabor', $cabor);
        }

        // Filter jenjang
        if (!empty($jenjang)) {
            $query->where('atlet.jenjang', $jenjang);
        }

        // Pagination
        $perPage      = 10;
        $atlet        = $query->paginate($perPage, 'atlet');
        $pager        = $query->pager;

        // Kirim ke view
        $data = [
            'title'         => 'Data Atlet',
            'atlet'         => $atlet,
            'pager'         => $pager,
            'search'        => $search,
            'caborList'     => $this->caborModel->findAll(),
            'caborFilter'   => $cabor,
            'selectedJenjang'=> $jenjang,
        ];

        return view('superadmin/atlet/index', $data);
    }
}

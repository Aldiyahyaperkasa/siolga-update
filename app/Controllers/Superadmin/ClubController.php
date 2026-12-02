<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\ClubModel;
use App\Models\CaborModel;

class ClubController extends BaseController
{
    protected $clubModel;
    protected $caborModel;

    public function __construct()
    {
        $this->clubModel = new ClubModel();
        $this->caborModel = new CaborModel();
    }

    public function index()
    {
        // Superadmin otomatis bisa melihat semua data
        $search       = $this->request->getGet('search');
        $caborFilter  = $this->request->getGet('cabor');

        $query = $this->clubModel
            ->select('
                club.*,
                cabor.nama_cabor,
                cabor.kode_cabor
            ')
            ->join('cabor', 'cabor.id_cabor = club.id_cabor_utama', 'left')
            ->orderBy('club.id_club', 'DESC');

        // Filter pencarian
        if (!empty($search)) {
            $query->groupStart()
                ->like('club.nama_club', $search)
                ->orLike('club.nama_pemilik', $search)
                ->groupEnd();
        }

        // Filter cabor
        if (!empty($caborFilter)) {
            $query->where('club.id_cabor_utama', $caborFilter);
        }

        // Pagination
        $perPage          = 10;
        $club             = $query->paginate($perPage, "club");
        $pager            = $query->pager;

        // Data untuk dikirim ke view
        $data = [
            'title'        => 'Data Club',
            'club'         => $club,
            'pager'        => $pager,
            'search'       => $search,
            'caborFilter'  => $caborFilter,
            'caborList'    => $this->caborModel->findAll()
        ];

        return view('superadmin/club/index', $data);
    }
}

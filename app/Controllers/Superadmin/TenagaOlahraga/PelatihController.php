<?php

namespace App\Controllers\Superadmin\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class PelatihController extends BaseController
{
    protected $tenagaModel;
    protected $caborModel;

    public function __construct()
    {
        $this->tenagaModel = new TenagaOlahragaModel();
        $this->caborModel  = new CaborModel();
    }

    // ============================================================
    // INDEX - TAMPILKAN SEMUA PELATIH (ROLE SUPERADMIN)
    // ============================================================
    public function index()
    {
        // Superadmin saja yang boleh akses
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to(base_url('superadmin/dashboard'))
                ->with('error', 'Akses ditolak.');
        }

        $search      = $this->request->getVar('search');
        $caborFilter = $this->request->getVar('cabor');

        $pelatihQuery = $this->tenagaModel
            ->select('tenaga_olahraga.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
            ->where('posisi', 'Pelatih')
            ->orderBy('tenaga_olahraga.id_tenaga', 'DESC');

        // Filter pencarian
        if (!empty($search)) {
            $pelatihQuery->groupStart()
                         ->like('tenaga_olahraga.nama_lengkap', $search)
                         ->groupEnd();
        }

        // Filter berdasarkan cabor
        if (!empty($caborFilter)) {
            $pelatihQuery->where('tenaga_olahraga.id_cabor', $caborFilter);
        }

        // Pagination
        $perPage = 10;
        $data['pelatih'] = $pelatihQuery->paginate($perPage, 'pelatih');
        $data['pager']   = $pelatihQuery->pager;

        // Data tambahan
        $data['search']      = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList']   = $this->caborModel->findAll();

        return view('superadmin/tenaga_olahraga/pelatih/index', $data);
    }
}

<?php

namespace App\Controllers\Superadmin\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class PemanduBakatController extends BaseController
{
    protected $tenagaModel;
    protected $caborModel;

    public function __construct()
    {
        $this->tenagaModel = new TenagaOlahragaModel();
        $this->caborModel  = new CaborModel();
    }

    public function index()
    {
        // Khusus superadmin
        if (session()->get('role') !== 'superadmin') {
            return redirect()
                ->to(base_url('superadmin/dashboard'))
                ->with('error', 'Akses ditolak.');
        }

        $search      = $this->request->getVar('search');
        $caborFilter = $this->request->getVar('cabor');

        $query = $this->tenagaModel
            ->select('tenaga_olahraga.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
            ->where('posisi', 'Pemandu Bakat')
            ->orderBy('tenaga_olahraga.id_tenaga', 'DESC');

        // Filter pencarian
        if (!empty($search)) {
            $query->groupStart()
                  ->like('tenaga_olahraga.nama_lengkap', $search)
                  ->groupEnd();
        }

        // Filter cabor
        if (!empty($caborFilter)) {
            $query->where('tenaga_olahraga.id_cabor', $caborFilter);
        }

        // Pagination
        $perPage = 10;
        $data = [
            'pemanduBakat' => $query->paginate($perPage, 'pemandu_bakat'),
            'pager'        => $query->pager,
            'search'       => $search,
            'caborFilter'  => $caborFilter,
            'caborList'    => $this->caborModel->findAll(),
        ];

        return view('superadmin/tenaga_olahraga/pemandu_bakat/index', $data);
    }
}

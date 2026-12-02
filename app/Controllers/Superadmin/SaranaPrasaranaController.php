<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\SaranaPrasaranaModel;

class SaranaPrasaranaController extends BaseController
{
    protected $saranaModel;

    public function __construct()
    {
        $this->saranaModel = new SaranaPrasaranaModel();
    }

    public function index()
    {
        // Input Filter
        $search         = $this->request->getVar('search');
        $filterTipe     = $this->request->getVar('tipe');
        $filterLokasi   = $this->request->getVar('lokasi');

        // Query dasar
        $query = $this->saranaModel->orderBy('id_sarana', 'DESC');

        // Pencarian nama fasilitas
        if (!empty($search)) {
            $query->groupStart()
                  ->like('nama_fasilitas', $search)
                  ->groupEnd();
        }

        // Filter tipe fasilitas
        if (!empty($filterTipe)) {
            $query->where('tipe_fasilitas', $filterTipe);
        }

        // Filter lokasi
        if (!empty($filterLokasi)) {
            $query->where('lokasi', $filterLokasi);
        }

        // Pagination
        $perPage = 10;
        $data = [
            'sarana'       => $query->paginate($perPage, 'sarana_prasarana'),
            'pager'        => $query->pager,
            'search'       => $search,
            'filterTipe'   => $filterTipe,
            'filterLokasi' => $filterLokasi,
            'listTipe'     => $this->saranaModel->select('tipe_fasilitas')->distinct()->findAll(),
            'listLokasi'   => $this->saranaModel->select('lokasi')->distinct()->findAll(),
        ];

        return view('superadmin/sarana_prasarana/index', $data);
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AtletModel;
use App\Models\CaborModel;

class AtletController extends BaseController
{
    protected $atletModel;

    protected $levelList = [
        'Daerah Level 1',
        'Daerah Level 2',
        'Nasional',
        'Internasional'
    ];    

    public function __construct()
    {
        $this->atletModel = new AtletModel();
        $this->caborModel = new CaborModel();

    }

    private function clearLandingCache()
    {
        $cache = \Config\Services::cache();
        $cache->delete('landing_page_html');
    }

    public function index()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Akses ditolak.');
        }

        $search = $this->request->getVar('search');
        $caborFilter = $this->request->getVar('cabor');
        $selectedJenjang = $this->request->getVar('jenjang');

        // mulai dari model, bukan builder
        $atletModel = $this->atletModel
            ->select('atlet.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = atlet.id_cabor', 'left')
            ->orderBy('atlet.id_atlet', 'DESC');

        // filter pencarian
        if (!empty($search)) {
            $atletModel->groupStart()
                    ->like('atlet.nama_lengkap', $search)
                    ->groupEnd();
        }

        // filter cabor
        if (!empty($caborFilter)) {
            $atletModel->where('atlet.id_cabor', $caborFilter);
        }

        // filter jenjang
        if (!empty($selectedJenjang)) {
            $atletModel->where('atlet.jenjang', $selectedJenjang);
        }

        // pagination HARUS dari model, bukan builder
        $perPage = 10;
        $data['atlet'] = $atletModel->paginate($perPage, 'atlet');
        $data['pager'] = $atletModel->pager;

        // data tambahan
        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();
        $data['selectedJenjang'] = $selectedJenjang;

        return view('admin/atlet/view_atlet', $data);
    }


    public function create()
    {
        $data['cabor'] = $this->caborModel->orderBy('nama_cabor', 'ASC')->findAll();
        $data['levelList'] = $this->levelList;
        return view('admin/atlet/create_atlet', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'nama_lengkap'  => 'required',
            'gender'        => 'required|in_list[Laki-laki,Perempuan]',
            'tanggal_lahir' => 'required|valid_date',
            'id_cabor'      => 'required|integer',
            'level'         => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'jenjang'       => 'required|in_list[SD,SMP,SMA,D3,S1,S2,S3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $tanggalLahir = $this->request->getPost('tanggal_lahir');
        $umur = $tanggalLahir ? (date_diff(date_create($tanggalLahir), date_create('today'))->y) : null;

        $data = [
            'nama_lengkap'   => $this->request->getPost('nama_lengkap'),
            'gender'         => $this->request->getPost('gender'),
            'tanggal_lahir'  => $tanggalLahir,
            'umur'           => $umur,
            'id_cabor'       => $this->request->getPost('id_cabor'),
            'nomor_tanding'  => $this->request->getPost('nomor_tanding'),
            'level'          => $this->request->getPost('level'),
            'jenjang'        => $this->request->getPost('jenjang'),
            'nama_sekolah'   => $this->request->getPost('nama_sekolah'),
            'alamat_sekolah' => $this->request->getPost('alamat_sekolah'),
            'created_at'     => date('Y-m-d H:i:s')
        ];
        $this->atletModel->insert($data);  
        $this->clearLandingCache();       
        return redirect()->to('/admin/atlet')->with('success', 'Data atlet berhasil ditambahkan');
    }

    public function edit($id)
    {
        $atlet = $this->atletModel->find($id);

        if (!$atlet) {
            return redirect()->to('/admin/atlet')->with('error', 'Data atlet tidak ditemukan.');
        }

        $data = [
            'atlet' => $atlet,
            'cabor' => $this->caborModel->orderBy('nama_cabor', 'ASC')->findAll(),
            'levelList' => $this->levelList
        ];

        return view('admin/atlet/edit_atlet', $data);
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();

        $rules = [
            'nama_lengkap'  => 'required',
            'gender'        => 'required|in_list[Laki-laki,Perempuan]',
            'tanggal_lahir' => 'required|valid_date',
            'id_cabor'      => 'required|integer',
            'level'         => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'jenjang'       => 'required|in_list[SD,SMP,SMA,D3,S1,S2,S3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }    

        $tanggalLahir = $this->request->getPost('tanggal_lahir');
        $umur = $tanggalLahir ? (date_diff(date_create($tanggalLahir), date_create('today'))->y) : null;

        $updateData = [
            'nama_lengkap'   => $this->request->getPost('nama_lengkap'),
            'gender'         => $this->request->getPost('gender'),
            'tanggal_lahir'  => $tanggalLahir,
            'umur'           => $umur,
            'id_cabor'       => $this->request->getPost('id_cabor'),
            'nomor_tanding'  => $this->request->getPost('nomor_tanding'),
            'level'          => $this->request->getPost('level'),
            'jenjang'        => $this->request->getPost('jenjang'),
            'nama_sekolah'   => $this->request->getPost('nama_sekolah'),
            'alamat_sekolah' => $this->request->getPost('alamat_sekolah'),
            'updated_at'     => date('Y-m-d H:i:s')
        ];

        $this->atletModel->update($id, $updateData);
        $this->clearLandingCache(); 
        return redirect()->to('/admin/atlet')->with('success', 'Data atlet berhasil diperbarui');
    }

    // Hapus Data
    public function delete($id)
    {

        $atlet = $this->atletModel->find($id);

        if (!$atlet) {
            return redirect()->to('/admin/atlet')->with('error', 'Data atlet tidak ditemukan.');
        }

        $this->atletModel->delete($id);
        $this->clearLandingCache(); 
        return redirect()->to('/admin/atlet')->with('success', 'Data atlet berhasil dihapus');
    }
}

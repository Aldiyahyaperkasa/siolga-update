<?php

namespace App\Controllers\Admin\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class FisioterapisController extends BaseController
{
    protected $tenagaModel;
    protected $caborModel;
    
    protected $levelList = [
        'Daerah Level 1',
        'Daerah Level 2',
        'Nasional',
        'Internasional'
    ];

    public function __construct()
    {
        $this->tenagaModel = new TenagaOlahragaModel();
        $this->caborModel = new CaborModel();
    }

    private function clearLandingCache()
    {
        $cache = \Config\Services::cache();
        $cache->delete('landing_page_html');
    } 

    public function index()
    {
        // Hanya admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Akses ditolak.');
        }

        $search = $this->request->getVar('search');
        $caborFilter = $this->request->getVar('cabor');

        $fisioterapisQuery = $this->tenagaModel
            ->where('posisi', 'Fisioterapis')
            ->orderBy('id_tenaga', 'DESC');

        // Filter pencarian
        if (!empty($search)) {
            $fisioterapisQuery->groupStart()
                              ->like('tenaga_olahraga.nama_lengkap', $search)
                              ->groupEnd();
        }

        // Filter cabor
        // if (!empty($caborFilter)) {
        //     $fisioterapisQuery->where('tenaga_olahraga.id_cabor', $caborFilter);
        // }

        // Pagination
        $perPage = 10; 
        $data['fisioterapis'] = $fisioterapisQuery->paginate($perPage, 'fisioterapis');
        $data['pager'] = $fisioterapisQuery->pager;

        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin/tenaga_olahraga/fisioterapis/view_fisioterapis', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Fisioterapis',
            // 'cabor' => $this->caborModel->orderBy('nama_cabor', 'ASC')->findAll(),
            'levelList' => $this->levelList,
        ];

        return view('admin/tenaga_olahraga/fisioterapis/create_fisioterapis', $data);
    }

    public function store()
    {
        $validation = $this->validate([
            'nama_lengkap'  => 'required',
            'gender'        => 'required',
            'tanggal_lahir' => 'required|valid_date',
            // 'id_cabor'      => 'required|integer',
            'asal'          => 'required|min_length[5]',
            'level' => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'sertifikat'    => 'permit_empty|uploaded[sertifikat]|ext_in[sertifikat,pdf,jpg,png,jpeg]',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('error', 'Lengkapi semua data yang diperlukan.');
        }

        $file = $this->request->getFile('sertifikat');
        $namaFile = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/sertifikat/', $namaFile);
        }

        $tanggal_lahir = $this->request->getPost('tanggal_lahir');
        $umur = date_diff(date_create($tanggal_lahir), date_create('today'))->y;

        $this->tenagaModel->insert([
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $tanggal_lahir,
            'umur'          => $umur,
            // 'id_cabor'      => $this->request->getPost('id_cabor'),
            'asal'          => $this->request->getPost('asal'),
            'level'         => $this->request->getPost('level'),
            'posisi'        => 'Fisioterapis',
            'sertifikat'    => $namaFile,
        ]);

        $this->clearLandingCache(); 

        return redirect()->to(site_url('admin/tenaga-olahraga/fisioterapis'))->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $fisioterapis = $this->tenagaModel->find($id);

        if (!$fisioterapis) {
            return redirect()->to('admin/tenaga-olahraga/fisioterapis')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Fisioterapis',
            'fisioterapis' => $fisioterapis,
            // 'cabor' => $this->caborModel->orderBy('nama_cabor', 'ASC')->findAll(),
            'levelList'    => $this->levelList,
        ];

        return view('admin/tenaga_olahraga/fisioterapis/edit_fisioterapis', $data);
    }

    public function update($id)
    {
        $fisioterapis = $this->tenagaModel->find($id);

        if (!$fisioterapis) {
            return redirect()->to('admin/tenaga-olahraga/fisioterapis')->with('error', 'Data tidak ditemukan.');
        }

        $validation = $this->validate([
            'nama_lengkap'  => 'required|',
            'gender'        => 'required',
            'tanggal_lahir' => 'required|valid_date',
            // 'id_cabor'      => 'required|integer',
            'asal' => 'required|min_length[5]',
            'level' => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'sertifikat'    => 'permit_empty|uploaded[sertifikat]|ext_in[sertifikat,pdf,jpg,png,jpeg]',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Mohon periksa kembali data Anda.');
        }

        $file = $this->request->getFile('sertifikat');
        $namaFile = $fisioterapis['sertifikat'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!empty($namaFile) && file_exists('uploads/sertifikat/' . $namaFile)) {
                unlink('uploads/sertifikat/' . $namaFile);
            }
            $namaFile = $file->getRandomName();
            $file->move('uploads/sertifikat/', $namaFile);
        }

        $tanggal_lahir = $this->request->getPost('tanggal_lahir');
        $umur = date_diff(date_create($tanggal_lahir), date_create('today'))->y;

        $this->tenagaModel->update($id, [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $tanggal_lahir,
            'umur'          => $umur,
            // 'id_cabor'      => $this->request->getPost('id_cabor'),
            'asal'          => $this->request->getPost('asal'),
            'level'         => $this->request->getPost('level'),
            'sertifikat'    => $namaFile,
        ]);

        $this->clearLandingCache(); 

        return redirect()->to(site_url('admin/tenaga-olahraga/fisioterapis'))->with('success', 'Data berhasil diperbarui!');
    }

    public function delete($id)
    {
        $fisioterapis = $this->tenagaModel->find($id);

        if ($fisioterapis) {
            if (!empty($fisioterapis['sertifikat']) && file_exists('uploads/sertifikat/' . $fisioterapis['sertifikat'])) {
                unlink('uploads/sertifikat/' . $fisioterapis['sertifikat']);
            }
            $this->tenagaModel->delete($id);
            return redirect()->to('admin/tenaga-olahraga/fisioterapis')->with('success', 'Data berhasil dihapus.');
        }

        $this->clearLandingCache(); 
        
        return redirect()->to('admin/tenaga-olahraga/fisioterapis')->with('error', 'Data tidak ditemukan.');
    }
}

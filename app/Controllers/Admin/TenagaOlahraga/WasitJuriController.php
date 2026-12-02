<?php

namespace App\Controllers\Admin\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class WasitJuriController extends BaseController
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

        $wasitQuery = $this->tenagaModel
            ->select('tenaga_olahraga.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
            ->where('posisi', 'Wasit/Juri')
            ->orderBy('tenaga_olahraga.id_tenaga', 'DESC');

        // Filter search
        if (!empty($search)) {
            $wasitQuery->groupStart()
                       ->like('tenaga_olahraga.nama_lengkap', $search)
                       ->groupEnd();
        }

        // Filter cabor
        if (!empty($caborFilter)) {
            $wasitQuery->where('tenaga_olahraga.id_cabor', $caborFilter);
        }

        // Pagination
        $perPage = 10; 
        $data['wasit'] = $wasitQuery->paginate($perPage, 'wasit');
        $data['pager'] = $wasitQuery->pager;

        // Data tambahan untuk form filter
        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin/tenaga_olahraga/wasit_juri/view_wasit_juri', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Wasit/Juri',
            'cabor' => $this->caborModel->orderBy('nama_cabor', 'ASC')->findAll(),
            'levelList' => $this->levelList,
        ];

        return view('admin/tenaga_olahraga/wasit_juri/create_wasit_juri', $data);
    }

    public function store()
    {
        $validation = $this->validate([
            'nama_lengkap'  => 'required',
            'gender'        => 'required',
            'tanggal_lahir' => 'required|valid_date',
            'id_cabor'      => 'required|integer',
            'level' => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'sertifikat'    => 'permit_empty|uploaded[sertifikat]|ext_in[sertifikat,pdf,jpg,png,jpeg]'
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
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'posisi'        => 'Wasit/Juri',
            'sertifikat'    => $namaFile,
        ]);

        $this->clearLandingCache();

        return redirect()->to(site_url('admin/tenaga-olahraga/wasit-juri'))->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $WasitJuri = $this->tenagaModel->find($id);

        if (!$WasitJuri) {
            return redirect()->to('admin/tenaga-olahraga/wasit-juri')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Wasit/Juri',
            'WasitJuri' => $WasitJuri,
            'cabor' => $this->caborModel->orderBy('nama_cabor', 'ASC')->findAll(),
            'levelList' => $this->levelList,
        ];

        return view('admin/tenaga_olahraga/wasit_juri/edit_wasit_juri', $data);
    }

    public function update($id)
    {
        $WasitJuri = $this->tenagaModel->find($id);

        if (!$WasitJuri) {
            return redirect()->to('admin/tenaga-olahraga/wasit-juri')->with('error', 'Data tidak ditemukan.');
        }

        $validation = $this->validate([
            'nama_lengkap'  => 'required|',
            'gender'        => 'required',
            'tanggal_lahir' => 'required|valid_date',
            'id_cabor'      => 'required|integer',
            'level' => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'sertifikat'    => 'permit_empty|uploaded[sertifikat]|ext_in[sertifikat,pdf,jpg,png,jpeg]'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Mohon periksa kembali data Anda.');
        }

        $file = $this->request->getFile('sertifikat');
        $namaFile = $WasitJuri['sertifikat'];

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
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'sertifikat'    => $namaFile,
        ]);

        $this->clearLandingCache();

        return redirect()->to(site_url('admin/tenaga-olahraga/wasit-juri'))->with('success', 'Data berhasil diperbarui!');
    }

    public function delete($id)
    {
        $WasitJuri = $this->tenagaModel->find($id);

        if ($WasitJuri) {
            if (!empty($WasitJuri['sertifikat']) && file_exists('uploads/sertifikat/' . $WasitJuri['sertifikat'])) {
                unlink('uploads/sertifikat/' . $WasitJuri['sertifikat']);
            }
            $this->tenagaModel->delete($id);
            return redirect()->to('admin/tenaga-olahraga/wasit-juri')->with('success', 'Data berhasil dihapus.');
        }

        $this->clearLandingCache();
        return redirect()->to('admin/tenaga-olahraga/wasit-juri')->with('error', 'Data tidak ditemukan.');
    }
}

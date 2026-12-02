<?php

namespace App\Controllers\Admin\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class PemanduBakatController extends BaseController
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

        $pemanduQuery = $this->tenagaModel
            ->select('tenaga_olahraga.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
            ->where('posisi', 'Pemandu Bakat')
            ->orderBy('tenaga_olahraga.id_tenaga', 'DESC');

        // FILTER PENCARIAN
        if (!empty($search)) {
            $pemanduQuery->groupStart()
                         ->like('tenaga_olahraga.nama_lengkap', $search)
                         ->groupEnd();
        }

        // FILTER CABOR
        if (!empty($caborFilter)) {
            $pemanduQuery->where('tenaga_olahraga.id_cabor', $caborFilter);
        }

        // PAGINATION
        $perPage = 10; 
        $data['PemanduBakat'] = $pemanduQuery->paginate($perPage, 'pemandu_bakat');
        $data['pager'] = $pemanduQuery->pager;

        // DATA TAMBAHAN UNTUK FILTER
        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin/tenaga_olahraga/pemandu_bakat/view_pemandu_bakat', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Pemandu Bakat',
            'cabor' => $this->caborModel->orderBy('nama_cabor', 'ASC')->findAll(),
            'levelList' => $this->levelList,           
        ];

        return view('admin/tenaga_olahraga/pemandu_bakat/create_pemandu_bakat', $data);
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
            'posisi'        => 'Pemandu Bakat',
            'sertifikat'    => $namaFile,
        ]);

        $this->clearLandingCache(); 

        return redirect()->to(site_url('admin/tenaga-olahraga/pemandu-bakat'))->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $PemanduBakat = $this->tenagaModel->find($id);

        if (!$PemanduBakat) {
            return redirect()->to('admin/tenaga-olahraga/pemandu-bakat')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Pemandu Bakat',
            'PemanduBakat' => $PemanduBakat,
            'cabor' => $this->caborModel->orderBy('nama_cabor', 'ASC')->findAll(),
            'levelList' => $this->levelList,
        ];

        return view('admin/tenaga_olahraga/pemandu_bakat/edit_pemandu_bakat', $data);
    }

    public function update($id)
    {
        $PemanduBakat = $this->tenagaModel->find($id);

        if (!$PemanduBakat) {
            return redirect()->to('admin/tenaga-olahraga/pemandu-bakat')->with('error', 'Data tidak ditemukan.');
        }

        $validation = $this->validate([
            'nama_lengkap'  => 'required',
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
        $namaFile = $PemanduBakat['sertifikat'];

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

        return redirect()->to(site_url('admin/tenaga-olahraga/pemandu-bakat'))->with('success', 'Data berhasil diperbarui!');
    }

    public function delete($id)
    {
        $PemanduBakat = $this->tenagaModel->find($id);

        if ($PemanduBakat) {
            if (!empty($PemanduBakat['sertifikat']) && file_exists('uploads/sertifikat/' . $PemanduBakat['sertifikat'])) {
                unlink('uploads/sertifikat/' . $PemanduBakat['sertifikat']);
            }
            $this->tenagaModel->delete($id);
            return redirect()->to('admin/tenaga-olahraga/pemandu-bakat')->with('success', 'Data berhasil dihapus.');
        }

        $this->clearLandingCache(); 

        return redirect()->to('admin/tenaga-olahraga/pemandu-bakat')->with('error', 'Data tidak ditemukan.');
    }
}

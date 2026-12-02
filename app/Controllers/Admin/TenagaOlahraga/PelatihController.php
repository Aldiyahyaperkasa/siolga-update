<?php

namespace App\Controllers\Admin\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class PelatihController extends BaseController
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
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Akses ditolak.');
        }

        $search = $this->request->getVar('search');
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

        // Filter cabor
        if (!empty($caborFilter)) {
            $pelatihQuery->where('tenaga_olahraga.id_cabor', $caborFilter);
        }

        // Pagination
        $perPage = 10;
        $data['pelatih'] = $pelatihQuery->paginate($perPage, 'pelatih');
        $data['pager'] = $pelatihQuery->pager;

        // Data tambahan untuk form filter
        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();
        
        return view('admin/tenaga_olahraga/pelatih/view_pelatih', $data);
    }


    public function create()
    {
        $data = [
            'title' => 'Tambah Pelatih',
            'cabor' => $this->caborModel->orderBy('nama_cabor', 'ASC')->findAll(),
            'levelList' => $this->levelList,
        ];

        return view('admin/tenaga_olahraga/pelatih/create_pelatih', $data);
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
            dd($this->validator->getErrors()); // debug sementara
            return redirect()->back()->withInput()->with('error', 'Lengkapi semua data yang diperlukan.');
        }

        // Upload sertifikat jika ada
        $file = $this->request->getFile('sertifikat');
        $namaFile = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/sertifikat/', $namaFile);
        }

        // Hitung umur otomatis
        $tanggal_lahir = $this->request->getPost('tanggal_lahir');
        $umur = date_diff(date_create($tanggal_lahir), date_create('today'))->y;

        $this->tenagaModel->insert([
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $tanggal_lahir,
            'umur'          => $umur,
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'posisi'        => 'Pelatih',
            'sertifikat'    => $namaFile,
        ]);

        $this->clearLandingCache(); 
        return redirect()->to(site_url('admin/tenaga-olahraga/pelatih'))->with('success', 'Data pelatih berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pelatih = $this->tenagaModel->find($id);

        if (!$pelatih) {
            return redirect()->to('admin/tenaga-olahraga/pelatih')->with('error', 'Data pelatih tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Pelatih',
            'pelatih' => $pelatih,
            'cabor' => $this->caborModel->orderBy('nama_cabor', 'ASC')->findAll(),
            'levelList' => $this->levelList,
        ];

        return view('admin/tenaga_olahraga/pelatih/edit_pelatih', $data);
    }

    public function update($id)
    {
        $pelatih = $this->tenagaModel->find($id);

        if (!$pelatih) {
            return redirect()->to('admin/tenaga-olahraga/pelatih')->with('error', 'Data pelatih tidak ditemukan.');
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
        $namaFile = $pelatih['sertifikat'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!empty($namaFile) && file_exists('uploads/sertifikat/' . $namaFile)) {
                unlink('uploads/sertifikat/' . $namaFile);
            }
            $namaFile = $file->getRandomName();
            $file->move('uploads/sertifikat/', $namaFile);
        }

        // Hitung ulang umur dari tanggal lahir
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
        return redirect()->to(site_url('admin/tenaga-olahraga/pelatih'))->with('success', 'Data pelatih berhasil diperbarui!');
    }

    public function delete($id)
    {
        $pelatih = $this->tenagaModel->find($id);

        if ($pelatih) {
            if (!empty($pelatih['sertifikat']) && file_exists('uploads/sertifikat/' . $pelatih['sertifikat'])) {
                unlink('uploads/sertifikat/' . $pelatih['sertifikat']);
            }
            $this->tenagaModel->delete($id);
            return redirect()->to('admin/tenaga-olahraga/pelatih')->with('success', 'Data pelatih berhasil dihapus.');
        }

        $this->clearLandingCache(); 
        return redirect()->to('admin/tenaga-olahraga/pelatih')->with('error', 'Data pelatih tidak ditemukan.');
    }
}

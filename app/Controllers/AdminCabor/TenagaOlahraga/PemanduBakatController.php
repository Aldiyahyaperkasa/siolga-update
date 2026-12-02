<?php

namespace App\Controllers\AdminCabor\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class PemanduBakatController extends BaseController
{
    protected $tenagaModel;
    protected $caborModel;
    protected $idCabor;
    protected $levelList = [
        'Daerah Level 1',
        'Daerah Level 2',
        'Nasional',
        'Internasional'
    ];
    public function __construct()
    {
        $this->tenagaModel = new TenagaOlahragaModel();
        $this->caborModel  = new CaborModel();
        $this->idCabor     = session()->get('id_cabor'); // ID cabang olahraga admin yang login
    }

    public function index()
    {
        // Hanya admin_cabor
        if (session()->get('role') !== 'admin_cabor') {
            return redirect()->to(base_url('admin_cabor/dashboard'))->with('error', 'Akses ditolak.');
        }

        // Input search & filter
        $search      = $this->request->getVar('search');
        $caborFilter = $this->request->getVar('cabor');

        // Query
        $query = $this->tenagaModel
            ->select('tenaga_olahraga.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
            ->where('tenaga_olahraga.posisi', 'Pemandu Bakat')
            ->where('tenaga_olahraga.id_cabor', $this->idCabor)
            ->orderBy('tenaga_olahraga.id_tenaga', 'DESC');

        // Search
        if (!empty($search)) {
            $query->groupStart()
                  ->like('tenaga_olahraga.nama_lengkap', $search)
                  ->groupEnd();
        }

        // Filter cabor
        if (!empty($caborFilter)) {
            $query->where('tenaga_olahraga.id_cabor', $caborFilter);
        }

        $perPage = 10;
        $data['pemandu_bakat'] = $query->paginate($perPage, 'pemandu_bakat');
        $data['pager']         = $query->pager;

        // Data tambahan
        $data['title']       = 'Data Pemandu Bakat';
        $data['search']      = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList']   = $this->caborModel->findAll();

        return view('admin_cabor/tenaga_olahraga/pemandu_bakat/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Pemandu Bakat';
        $data['cabor'] = $this->caborModel->findAll();
        $data['levelList'] = $this->levelList;

        return view('admin_cabor/tenaga_olahraga/pemandu_bakat/create', $data);
    }

    public function save()
    {
        $validation = $this->validate([
            'nama_lengkap' => 'required|min_length[3]',
            'gender'       => 'required',
            'tanggal_lahir'=> 'required|valid_date',
            'level'        => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'sertifikat'   => 'permit_empty|uploaded[sertifikat]|ext_in[sertifikat,pdf,jpg,png,jpeg]'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('error', 'Lengkapi semua data yang diperlukan.');
        }

        // Upload sertifikat (jika ada)
        $file = $this->request->getFile('sertifikat');
        $namaFile = '';
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/sertifikat/', $namaFile);
        }

        // Hitung umur otomatis
        $tanggal_lahir = $this->request->getPost('tanggal_lahir');
        $umur = date_diff(date_create($tanggal_lahir), date_create('today'))->y;

        // Simpan ke database
        $this->tenagaModel->insert([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'gender'       => $this->request->getPost('gender'),
            'tanggal_lahir'=> $tanggal_lahir,
            'umur'         => $umur,
            'id_cabor'     => $this->idCabor,
            'posisi'       => 'Pemandu Bakat',
            'level'        => $this->request->getPost('level'),
            'sertifikat'   => $namaFile,
        ]);

        return redirect()->to('admin-cabor/tenaga-olahraga/pemandu-bakat')->with('success', 'Data Pemandu Bakat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Pemandu Bakat';
        $data['pemandu'] = $this->tenagaModel->find($id);
        $data['cabor'] = $this->caborModel->findAll();
        $data['levelList'] = $this->levelList;

        if (!$data['pemandu']) {
            return redirect()->to('admin-cabor/tenaga-olahraga/pemandu-bakat')->with('error', 'Data tidak ditemukan.');
        }

        return view('admin_cabor/tenaga_olahraga/pemandu_bakat/edit', $data);
    }

    public function update($id)
    {
        $pemandu = $this->tenagaModel->find($id);
        if (!$pemandu) {
            return redirect()->to('admin-cabor/tenaga-olahraga/pemandu-bakat')->with('error', 'Data tidak ditemukan.');
        }

        $file = $this->request->getFile('sertifikat');
        $namaFile = $pemandu['sertifikat'];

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
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'gender'       => $this->request->getPost('gender'),
            'tanggal_lahir'=> $tanggal_lahir,
            'umur'         => $umur,
            'level'        => $this->request->getPost('level'),
            'sertifikat'   => $namaFile,
        ]);

        return redirect()->to('admin-cabor/tenaga-olahraga/pemandu-bakat')->with('success', 'Data Pemandu Bakat berhasil diperbarui.');
    }

    public function delete($id)
    {
        $pemandu = $this->tenagaModel->find($id);
        if ($pemandu) {
            if (!empty($pemandu['sertifikat']) && file_exists('uploads/sertifikat/' . $pemandu['sertifikat'])) {
                unlink('uploads/sertifikat/' . $pemandu['sertifikat']);
            }
            $this->tenagaModel->delete($id);
            return redirect()->to('admin-cabor/tenaga-olahraga/pemandu-bakat')->with('success', 'Data berhasil dihapus.');
        }

        return redirect()->to('admin-cabor/tenaga-olahraga/pemandu-bakat')->with('error', 'Data tidak ditemukan.');
    }
}

<?php

namespace App\Controllers\AdminCabor\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class WasitJuriController extends BaseController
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
        $this->caborModel = new CaborModel();
        $this->idCabor = session()->get('id_cabor');
        helper(['form', 'url']);
    }

    public function index()
    {
        // Hanya admin_cabor
        if (session()->get('role') !== 'admin_cabor') {
            return redirect()->to(base_url('admin_cabor/dashboard'))->with('error', 'Akses ditolak.');
        }

        // Input filter & search
        $search = $this->request->getVar('search');
        $caborFilter = $this->request->getVar('cabor');

        // Query
        $wasitQuery = $this->tenagaModel
            ->select('tenaga_olahraga.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
            ->where('tenaga_olahraga.posisi', 'Wasit/Juri')
            ->where('tenaga_olahraga.id_cabor', $this->idCabor)
            ->orderBy('tenaga_olahraga.id_tenaga', 'DESC');

        // 🔍 Pencarian
        if (!empty($search)) {
            $wasitQuery->groupStart()
                ->like('tenaga_olahraga.nama_lengkap', $search)
                ->groupEnd();
        }

        // 🎯 Filter Cabang Olahraga
        if (!empty($caborFilter)) {
            $wasitQuery->where('tenaga_olahraga.id_cabor', $caborFilter);
        }

        // 🔢 Pagination
        $perPage = 10;
        $data['wasit_juri'] = $wasitQuery->paginate($perPage, 'wasit_juri');
        $data['pager'] = $wasitQuery->pager;

        // Data tambahan
        $data['title'] = 'Data Wasit / Juri';
        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin_cabor/tenaga_olahraga/wasit_juri/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Wasit / Juri';
        $data['cabor'] = $this->caborModel->findAll();
        $data['levelList'] = $this->levelList;

        return view('admin_cabor/tenaga_olahraga/wasit_juri/create', $data);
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

        $file = $this->request->getFile('sertifikat');
        $namaFile = '';
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/sertifikat/', $namaFile);
        }

        $tglLahir = $this->request->getPost('tanggal_lahir');
        $umur = date_diff(date_create($tglLahir), date_create('today'))->y;

        $this->tenagaModel->insert([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'gender'       => $this->request->getPost('gender'),
            'tanggal_lahir'=> $tglLahir,
            'umur'         => $umur,
            'id_cabor'     => $this->idCabor,
            'posisi'       => 'Wasit/Juri',
            'level'        => $this->request->getPost('level'),
            'sertifikat'   => $namaFile
        ]);

        return redirect()->to('admin-cabor/tenaga-olahraga/wasit-juri')->with('success', 'Data Wasit / Juri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Wasit / Juri';
        $data['wasit'] = $this->tenagaModel->find($id);
        $data['cabor'] = $this->caborModel->findAll();
        $data['levelList'] = $this->levelList;

        if (!$data['wasit']) {
            return redirect()->to('admin-cabor/tenaga-olahraga/wasit-juri')->with('error', 'Data tidak ditemukan.');
        }

        return view('admin_cabor/tenaga_olahraga/wasit_juri/edit', $data);
    }

    public function update($id)
    {
        $wasit = $this->tenagaModel->find($id);
        if (!$wasit) {
            return redirect()->to('admin-cabor/tenaga-olahraga/wasit-juri')->with('error', 'Data tidak ditemukan.');
        }

        $file = $this->request->getFile('sertifikat');
        $namaFile = $wasit['sertifikat'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!empty($namaFile) && file_exists('uploads/sertifikat/' . $namaFile)) {
                unlink('uploads/sertifikat/' . $namaFile);
            }
            $namaFile = $file->getRandomName();
            $file->move('uploads/sertifikat/', $namaFile);
        }

        $tglLahir = $this->request->getPost('tanggal_lahir');
        $umur = date_diff(date_create($tglLahir), date_create('today'))->y;

        $this->tenagaModel->update($id, [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'gender'       => $this->request->getPost('gender'),
            'tanggal_lahir'=> $tglLahir,
            'umur'         => $umur,
            'level'        => $this->request->getPost('level'),
            'sertifikat'   => $namaFile
        ]);

        return redirect()->to('admin-cabor/tenaga-olahraga/wasit-juri')->with('success', 'Data Wasit / Juri berhasil diperbarui.');
    }

    public function delete($id)
    {
        $wasit = $this->tenagaModel->find($id);
        if ($wasit) {
            if (!empty($wasit['sertifikat']) && file_exists('uploads/sertifikat/' . $wasit['sertifikat'])) {
                unlink('uploads/sertifikat/' . $wasit['sertifikat']);
            }
            $this->tenagaModel->delete($id);
            return redirect()->to('admin-cabor/tenaga-olahraga/wasit-juri')->with('success', 'Data berhasil dihapus.');
        }

        return redirect()->to('admin-cabor/tenaga-olahraga/wasit-juri')->with('error', 'Data tidak ditemukan.');
    }
}

<?php

namespace App\Controllers\AdminCabor\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class AsistenPelatihController extends BaseController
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
        $this->idCabor = session()->get('id_cabor'); // ID cabang olahraga dari session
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

        // Query utama
        $asistenQuery = $this->tenagaModel
            ->select('tenaga_olahraga.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
            ->where('tenaga_olahraga.posisi', 'Asisten Pelatih')
            ->where('tenaga_olahraga.id_cabor', $this->idCabor)
            ->orderBy('tenaga_olahraga.id_tenaga', 'DESC');

        // Filter pencarian
        if (!empty($search)) {
            $asistenQuery->groupStart()
                         ->like('tenaga_olahraga.nama_lengkap', $search)
                         ->groupEnd();
        }

        // Filter cabang olahraga
        if (!empty($caborFilter)) {
            $asistenQuery->where('tenaga_olahraga.id_cabor', $caborFilter);
        }

        // Pagination
        $perPage = 10;
        $data['asisten_pelatih'] = $asistenQuery->paginate($perPage, 'asisten_pelatih');
        $data['pager'] = $asistenQuery->pager;

        // Data tambahan
        $data['title'] = 'Data Asisten Pelatih';
        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin_cabor/tenaga_olahraga/asisten_pelatih/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Asisten Pelatih';
        $data['cabor'] = $this->caborModel->findAll();
        $data['levelList'] = $this->levelList;

        return view('admin_cabor/tenaga_olahraga/asisten_pelatih/create', $data);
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

        // Upload sertifikat jika ada
        $file = $this->request->getFile('sertifikat');
        $namaFile = '';
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/sertifikat/', $namaFile);
        }

        // Hitung umur otomatis
        $tanggal_lahir = $this->request->getPost('tanggal_lahir');
        $umur = date_diff(date_create($tanggal_lahir), date_create('today'))->y;

        $this->tenagaModel->insert([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'gender'       => $this->request->getPost('gender'),
            'tanggal_lahir'=> $tanggal_lahir,
            'umur'         => $umur,
            'id_cabor'     => $this->idCabor,
            'posisi'       => 'Asisten Pelatih',
            'level'        => $this->request->getPost('level'),
            'sertifikat'   => $namaFile,
        ]);

        return redirect()->to('admin-cabor/tenaga-olahraga/asisten-pelatih')->with('success', 'Data Asisten Pelatih berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Asisten Pelatih';
        $data['asisten'] = $this->tenagaModel->find($id);
        $data['cabor'] = $this->caborModel->findAll();
        $data['levelList'] = $this->levelList;

        if (!$data['asisten']) {
            return redirect()->to('admin-cabor/tenaga-olahraga/asisten-pelatih')->with('error', 'Data tidak ditemukan.');
        }

        return view('admin_cabor/tenaga_olahraga/asisten_pelatih/edit', $data);
    }

    public function update($id)
    {
        $asisten = $this->tenagaModel->find($id);
        if (!$asisten) {
            return redirect()->to('admin-cabor/tenaga-olahraga/asisten-pelatih')->with('error', 'Data tidak ditemukan.');
        }

        $file = $this->request->getFile('sertifikat');
        $namaFile = $asisten['sertifikat'];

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

        return redirect()->to('admin-cabor/tenaga-olahraga/asisten-pelatih')->with('success', 'Data Asisten Pelatih berhasil diperbarui.');
    }

    public function delete($id)
    {
        $asisten = $this->tenagaModel->find($id);
        if ($asisten) {
            if (!empty($asisten['sertifikat']) && file_exists('uploads/sertifikat/' . $asisten['sertifikat'])) {
                unlink('uploads/sertifikat/' . $asisten['sertifikat']);
            }
            $this->tenagaModel->delete($id);
            return redirect()->to('admin-cabor/tenaga-olahraga/asisten-pelatih')->with('success', 'Data berhasil dihapus.');
        }

        return redirect()->to('admin-cabor/tenaga-olahraga/asisten-pelatih')->with('error', 'Data tidak ditemukan.');
    }
}

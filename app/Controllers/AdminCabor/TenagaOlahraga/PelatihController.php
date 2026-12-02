<?php

namespace App\Controllers\AdminCabor\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class PelatihController extends BaseController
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
        $this->idCabor = session()->get('id_cabor'); // ID cabang olahraga dari session login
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
        $pelatihQuery = $this->tenagaModel
            ->select('tenaga_olahraga.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
            ->where('tenaga_olahraga.posisi', 'Pelatih')
            ->where('tenaga_olahraga.id_cabor', $this->idCabor)
            ->orderBy('tenaga_olahraga.id_tenaga', 'DESC');

        // Filter pencarian
        if (!empty($search)) {
            $pelatihQuery->groupStart()
                         ->like('tenaga_olahraga.nama_lengkap', $search)
                         ->groupEnd();
        }

        // Filter cabang olahraga
        if (!empty($caborFilter)) {
            $pelatihQuery->where('tenaga_olahraga.id_cabor', $caborFilter);
        }

        // Pagination
        $perPage = 10;
        $data['pelatih'] = $pelatihQuery->paginate($perPage, 'pelatih');
        $data['pager']   = $pelatihQuery->pager;

        // Data tambahan
        $data['title'] = 'Data Pelatih';
        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin_cabor/tenaga_olahraga/pelatih/index', $data);
    }
    
    public function create()
    {
        $data['title'] = 'Tambah Pelatih';
        $data['cabor'] = $this->caborModel->findAll();
        $data['levelList'] = $this->levelList;

        return view('admin_cabor/tenaga_olahraga/pelatih/create', $data);
    }

    public function store()
    {
        $validation = $this->validate([
            'nama_lengkap'  => 'required|min_length[3]',
            'gender'        => 'required',
            'tanggal_lahir' => 'required|valid_date',
            'level'         => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'sertifikat'    => 'permit_empty|uploaded[sertifikat]|ext_in[sertifikat,pdf,jpg,png,jpeg]'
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

        // Hitung umur otomatis dari tanggal lahir
        $tanggal_lahir = $this->request->getPost('tanggal_lahir');
        $umur = date_diff(date_create($tanggal_lahir), date_create('today'))->y;

        $this->tenagaModel->insert([
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $tanggal_lahir,
            'umur'          => $umur,
            'id_cabor'      => $this->idCabor,
            'posisi'        => 'Pelatih',
            'level'         => $this->request->getPost('level'),
            'sertifikat'    => $namaFile,
        ]);

        return redirect()->to('admin-cabor/tenaga-olahraga/pelatih')->with('success', 'Data Pelatih berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Data Pelatih';
        $data['pelatih'] = $this->tenagaModel
            ->where('id_cabor', $this->idCabor)
            ->where('posisi', 'Pelatih')
            ->find($id);

        $data['cabor'] = $this->caborModel->findAll();
        $data['levelList'] = $this->levelList;

        if (!$data['pelatih']) {
            return redirect()->to('admin-cabor/tenaga-olahraga/pelatih')->with('error', 'Data pelatih tidak ditemukan atau bukan milik Anda.');
        }

        return view('admin_cabor/tenaga_olahraga/pelatih/edit', $data);
    }

    public function update($id)
    {
        $pelatih = $this->tenagaModel
            ->where('id_cabor', $this->idCabor)
            ->where('posisi', 'Pelatih')
            ->find($id);

        if (!$pelatih) {
            return redirect()->to('admin-cabor/tenaga-olahraga/pelatih')->with('error', 'Data pelatih tidak ditemukan atau bukan milik Anda.');
        }

        // Upload sertifikat baru (jika ada)
        $file = $this->request->getFile('sertifikat');
        $namaFile = $pelatih['sertifikat'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus sertifikat lama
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
            'level'         => $this->request->getPost('level'),
            'sertifikat'    => $namaFile,
        ]);

        return redirect()->to('admin-cabor/tenaga-olahraga/pelatih')->with('success', 'Data Pelatih berhasil diperbarui.');
    }

    public function delete($id)
    {
        $pelatih = $this->tenagaModel
            ->where('id_cabor', $this->idCabor)
            ->where('posisi', 'Pelatih')
            ->find($id);

        if ($pelatih) {
            if (!empty($pelatih['sertifikat']) && file_exists('uploads/sertifikat/' . $pelatih['sertifikat'])) {
                unlink('uploads/sertifikat/' . $pelatih['sertifikat']);
            }

            $this->tenagaModel->delete($id);
            return redirect()->to('admin-cabor/tenaga-olahraga/pelatih')->with('success', 'Data Pelatih berhasil dihapus.');
        }

        return redirect()->to('admin-cabor/tenaga-olahraga/pelatih')->with('error', 'Data pelatih tidak ditemukan.');
    }
}

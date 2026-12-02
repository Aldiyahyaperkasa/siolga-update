<?php

namespace App\Controllers\AdminCabor\TenagaOlahraga;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class FisioterapisController extends BaseController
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

        // Input
        $search = $this->request->getVar('search');
        $caborFilter = $this->request->getVar('cabor');

        // Query utama
        $query = $this->tenagaModel
            ->where('posisi', 'Fisioterapis')
            ->orderBy('id_tenaga', 'DESC');        
            // ->select('tenaga_olahraga.*, cabor.nama_cabor, cabor.kode_cabor')
            // ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
            // ->where('tenaga_olahraga.posisi', 'Fisioterapis')
            // ->where('tenaga_olahraga.id_cabor', $this->idCabor)
            // ->orderBy('tenaga_olahraga.id_tenaga', 'DESC');

        // Search
        if (!empty($search)) {
            $query->groupStart()
                ->like('tenaga_olahraga.nama_lengkap', $search)
                ->groupEnd();
        }

        // Filter Cabor
        // if (!empty($caborFilter)) {
        //     $query->where('tenaga_olahraga.id_cabor', $caborFilter);
        // }

        // Pagination
        $perPage = 10;
        $data['fisioterapis'] = $query->paginate($perPage, 'fisioterapis');
        $data['pager'] = $query->pager;

        // Data ke view
        $data['title'] = "Data Fisioterapis";
        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin_cabor/tenaga_olahraga/fisioterapis/index', $data);
    }


    public function create()
    {
        $data['title'] = 'Tambah Fisioterapis';
        // $data['cabor'] = $this->caborModel->findAll();
        $data['levelList'] = $this->levelList;

        return view('admin_cabor/tenaga_olahraga/fisioterapis/create', $data);
    }

    public function save()
    {
        $validation = $this->validate([
            'nama_lengkap' => 'required|min_length[3]',
            'gender'       => 'required',
            'tanggal_lahir'=> 'required|valid_date',
            'asal'          => 'required|min_length[5]',
            'level'        => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'sertifikat'   => 'permit_empty|ext_in[sertifikat,pdf,jpg,png,jpeg]'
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

        $tanggal_lahir = $this->request->getPost('tanggal_lahir');
        $umur = date_diff(date_create($tanggal_lahir), date_create('today'))->y;

        $this->tenagaModel->insert([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'gender'       => $this->request->getPost('gender'),
            'tanggal_lahir'=> $tanggal_lahir,
            'umur'         => $umur,
            // 'id_cabor'     => $this->idCabor,
            'asal'          => $this->request->getPost('asal'),
            'posisi'       => 'Fisioterapis',
            'level'        => $this->request->getPost('level'),
            'sertifikat'   => $namaFile,
        ]);

        return redirect()->to('admin-cabor/tenaga-olahraga/fisioterapis')->with('success', 'Data Fisioterapis berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Fisioterapis';
        $data['fisioterapis'] = $this->tenagaModel->find($id);
        // $data['cabor'] = $this->caborModel->findAll();
        $data['levelList'] = $this->levelList;

        if (!$data['fisioterapis']) {
            return redirect()->to('admin-cabor/tenaga-olahraga/fisioterapis')->with('error', 'Data tidak ditemukan.');
        }

        return view('admin_cabor/tenaga_olahraga/fisioterapis/edit', $data);
    }

    public function update($id)
    {
        $fisioterapis = $this->tenagaModel->find($id);
        if (!$fisioterapis) {
            return redirect()->to('admin-cabor/tenaga-olahraga/fisioterapis')->with('error', 'Data tidak ditemukan.');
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
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'gender'       => $this->request->getPost('gender'),
            'tanggal_lahir'=> $tanggal_lahir,
            'umur'         => $umur,
            'asal'          => $this->request->getPost('asal'),
            'level'        => $this->request->getPost('level'),
            'sertifikat'   => $namaFile,
        ]);

        return redirect()->to('admin-cabor/tenaga-olahraga/fisioterapis')->with('success', 'Data Fisioterapis berhasil diperbarui.');
    }

    public function delete($id)
    {
        $fisioterapis = $this->tenagaModel->find($id);
        if ($fisioterapis) {
            if (!empty($fisioterapis['sertifikat']) && file_exists('uploads/sertifikat/' . $fisioterapis['sertifikat'])) {
                unlink('uploads/sertifikat/' . $fisioterapis['sertifikat']);
            }
            $this->tenagaModel->delete($id);
            return redirect()->to('admin-cabor/tenaga-olahraga/fisioterapis')->with('success', 'Data berhasil dihapus.');
        }

        return redirect()->to('admin-cabor/tenaga-olahraga/fisioterapis')->with('error', 'Data tidak ditemukan.');
    }
}

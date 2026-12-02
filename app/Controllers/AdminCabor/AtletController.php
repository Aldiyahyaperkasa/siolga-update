<?php

namespace App\Controllers\AdminCabor;

use App\Controllers\BaseController;
use App\Models\AtletModel;
use App\Models\CaborModel;

class AtletController extends BaseController
{
    protected $atletModel;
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
        $this->atletModel = new AtletModel();
        $this->caborModel = new CaborModel();
        $this->idCabor = session()->get('id_cabor'); // Ambil id_cabor dari sesi login admin cabor
    }

    public function index()
    {
        // Pastikan hanya admin cabor yang bisa akses
        if (session()->get('role') !== 'admin_cabor') {
            return redirect()->to(base_url('admin_cabor/dashboard'))->with('error', 'Akses ditolak.');
        }

        // Ambil input filter
        $search = $this->request->getVar('search');
        $caborFilter = $this->request->getVar('cabor');
        $selectedJenjang = $this->request->getVar('jenjang');

        // Mulai query dari model, bukan builder mentah
        $atletModel = $this->atletModel
            ->select('atlet.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = atlet.id_cabor', 'left')
            ->where('atlet.id_cabor', $this->idCabor)
            ->orderBy('atlet.id_atlet', 'DESC');

        // Filter pencarian
        if (!empty($search)) {
            $atletModel->groupStart()
                    ->like('atlet.nama_lengkap', $search)
                    ->groupEnd();
        }

        // Filter cabor (jika admin cabor bisa melihat beberapa cabang)
        if (!empty($caborFilter)) {
            $atletModel->where('atlet.id_cabor', $caborFilter);
        }

        // Filter jenjang
        if (!empty($selectedJenjang)) {
            $atletModel->where('atlet.jenjang', $selectedJenjang);
        }

        $perPage = 10;
        $data['atlet'] = $atletModel->paginate($perPage, 'atlet');
        $data['pager'] = $atletModel->pager;

        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['selectedJenjang'] = $selectedJenjang;

        // Dropdown data
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin_cabor/atlet/index', $data);
    }


    public function create()
    {
        return view('admin_cabor/atlet/create', [
            'levelList' => $this->levelList
        ]);
    }

    public function store()
    {
        $data = [
            'nama_lengkap'   => $this->request->getPost('nama_lengkap'),
            'gender'         => $this->request->getPost('gender'),
            'tanggal_lahir'  => $this->request->getPost('tanggal_lahir'),
            'nomor_tanding'  => $this->request->getPost('nomor_tanding'),
            'level'          => $this->request->getPost('level'),
            'jenjang'        => $this->request->getPost('jenjang'),
            'nama_sekolah'   => $this->request->getPost('nama_sekolah'),
            'alamat_sekolah' => $this->request->getPost('alamat_sekolah'),
            'id_cabor'       => $this->idCabor,
            'created_at'     => date('Y-m-d H:i:s')
        ];

        if ($this->atletModel->insert($data)) {
            return redirect()->to('/admin-cabor/atlet')
                ->with('success', 'Atlet berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan atlet.');
    }

    public function edit($id)
    {
        $atlet = $this->atletModel
            ->where('id_cabor', $this->idCabor)
            ->find($id);

        if (!$atlet) {
            return redirect()->back()->with('error', 'Data atlet tidak ditemukan atau bukan milik Anda.');
        }

        return view('admin_cabor/atlet/edit', [
            'atlet' => $atlet,
            'levelList' => $this->levelList
        ]);
    }

    public function update($id)
    {
        $atlet = $this->atletModel
            ->where('id_cabor', $this->idCabor)
            ->find($id);

        if (!$atlet) {
            return redirect()->back()->with('error', 'Data atlet tidak ditemukan atau bukan milik Anda.');
        }

        $updateData = [
            'nama_lengkap'   => $this->request->getPost('nama_lengkap'),
            'gender'         => $this->request->getPost('gender'),
            'tanggal_lahir'  => $this->request->getPost('tanggal_lahir'),
            'nomor_tanding'  => $this->request->getPost('nomor_tanding'),
            'level'          => $this->request->getPost('level'),
            'jenjang'        => $this->request->getPost('jenjang'),
            'nama_sekolah'   => $this->request->getPost('nama_sekolah'),
            'alamat_sekolah' => $this->request->getPost('alamat_sekolah'),
        ];

        if ($this->atletModel->update($id, $updateData)) {
            return redirect()->to('/admin-cabor/atlet')
                ->with('success', 'Data atlet berhasil diperbarui.');
        }

        return redirect()->to('/admin-cabor/atlet')->with('success', 'Data atlet berhasil diperbarui.');
    }

    public function delete($id)
    {
        $atlet = $this->atletModel
            ->where('id_cabor', $this->idCabor)
            ->find($id);

        if (!$atlet) {
            return redirect()->back()->with('error', 'Data atlet tidak ditemukan atau bukan milik Anda.');
        }

        $this->atletModel->delete($id);

        return redirect()->to('/admin-cabor/atlet')->with('success', 'Data atlet berhasil dihapus.');
    }
}

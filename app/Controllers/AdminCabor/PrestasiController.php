<?php

namespace App\Controllers\AdminCabor;

use App\Controllers\BaseController;
use App\Models\PrestasiModel;
use App\Models\CaborModel;

class PrestasiController extends BaseController
{
    protected $prestasiModel;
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
        $this->prestasiModel = new PrestasiModel();
        $this->caborModel = new CaborModel();
        $this->idCabor = session()->get('id_cabor');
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
        $prestasiQuery = $this->prestasiModel
            ->select('prestasi.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = prestasi.id_cabor', 'left')
            ->where('prestasi.id_cabor', $this->idCabor)
            ->orderBy('prestasi.id_prestasi', 'DESC');

        // Filter pencarian
        if (!empty($search)) {
            $prestasiQuery->groupStart()
                ->like('prestasi.deskripsi', $search)
                ->orLike('prestasi.lokasi', $search)
                ->groupEnd();
        }

        // Filter cabor
        if (!empty($caborFilter)) {
            $prestasiQuery->where('prestasi.id_cabor', $caborFilter);
        }

        // Pagination
        $perPage = 10;
        $data['prestasi'] = $prestasiQuery->paginate($perPage, 'prestasi');
        $data['pager'] = $prestasiQuery->pager;

        // Data tambahan
        $data['title'] = 'Data Prestasi';
        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin_cabor/prestasi/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Prestasi';
        $data['levelList'] = $this->levelList;

        return view('admin_cabor/prestasi/create', $data);
    }

    public function store()
    {
        $validation = $this->validate([
            'deskripsi' => 'required',
            'lokasi'    => 'required',
            'level'     => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'foto'      => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $foto = $this->request->getFile('foto');
        $namaFoto = $foto->getRandomName();
        $foto->move('uploads/prestasi', $namaFoto);

        $this->prestasiModel->save([
            'deskripsi' => $this->request->getPost('deskripsi'),
            'lokasi'    => $this->request->getPost('lokasi'),
            'level'     => $this->request->getPost('level'),
            'foto'      => $namaFoto,
            'id_cabor'  => session()->get('id_cabor')
        ]);

        return redirect()->to('/admin-cabor/prestasi')->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $idCabor = session()->get('id_cabor');
        $data['prestasi'] = $this->prestasiModel
            ->where('id_prestasi', $id)
            ->where('id_cabor', $idCabor)
            ->first();
        $data['levelList'] = $this->levelList;

        if (!$data['prestasi']) {
            return redirect()->to('/admin-cabor/prestasi')->with('error', 'Data tidak ditemukan atau tidak diizinkan.');
        }

        $data['title'] = 'Edit Prestasi';
        return view('admin_cabor/prestasi/edit', $data);
    }

    public function update($id)
    {
        $idCabor = session()->get('id_cabor');
        $prestasi = $this->prestasiModel
            ->where('id_prestasi', $id)
            ->where('id_cabor', $idCabor)
            ->first();

        if (!$prestasi) {
            return redirect()->to('/admin-cabor/prestasi')->with('error', 'Tidak diizinkan mengubah data ini.');
        }

        $fotoBaru = $this->request->getFile('foto');
        $namaFoto = $prestasi['foto'];

        if ($fotoBaru && $fotoBaru->isValid() && !$fotoBaru->hasMoved()) {
            if (file_exists('uploads/prestasi/' . $prestasi['foto'])) {
                unlink('uploads/prestasi/' . $prestasi['foto']);
            }
            $namaFoto = $fotoBaru->getRandomName();
            $fotoBaru->move('uploads/prestasi', $namaFoto);
        }

        $this->prestasiModel->update($id, [
            'deskripsi' => $this->request->getPost('deskripsi'),
            'lokasi'    => $this->request->getPost('lokasi'),
            'level'     => $this->request->getPost('level'),
            'foto'      => $namaFoto,
        ]);

        return redirect()->to('/admin-cabor/prestasi')->with('success', 'Data berhasil diperbarui.');
    }

    public function delete($id)
    {
        $idCabor = session()->get('id_cabor');
        $prestasi = $this->prestasiModel
            ->where('id_prestasi', $id)
            ->where('id_cabor', $idCabor)
            ->first();

        if (!$prestasi) {
            return redirect()->to('/admin-cabor/prestasi')->with('error', 'Tidak diizinkan menghapus data ini.');
        }

        if (file_exists('uploads/prestasi/' . $prestasi['foto'])) {
            unlink('uploads/prestasi/' . $prestasi['foto']);
        }

        $this->prestasiModel->delete($id);

        return redirect()->to('/admin-cabor/prestasi')->with('success', 'Data berhasil dihapus.');
    }
}

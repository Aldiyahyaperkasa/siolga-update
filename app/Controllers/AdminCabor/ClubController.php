<?php

namespace App\Controllers\AdminCabor;

use App\Controllers\BaseController;
use App\Models\ClubModel;
use App\Models\CaborModel;

class ClubController extends BaseController
{
    protected $clubModel;
    protected $caborModel;
    protected $idCabor;

    public function __construct()
    {
        $this->clubModel = new ClubModel();
        $this->caborModel = new CaborModel();
        helper(['form', 'url']);

        $this->idCabor = session()->get('id_cabor');
    }

    public function index()
    {
        $search = $this->request->getVar('search');
        $filterManajer = $this->request->getVar('manajer');

        // mulai dari model
        $clubModel = $this->clubModel
            ->select('club.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = club.id_cabor_utama', 'left')
            ->where('club.id_cabor_utama', $this->idCabor)
            ->orderBy('club.id_club', 'DESC');

        // 🔍 Pencarian
        if (!empty($search)) {
            $clubModel->groupStart()
                ->like('club.nama_club', $search)
                ->orLike('club.email', $search)
                ->orLike('club.nama_pemilik', $search)
                ->orLike('club.nama_manajer', $search)
                ->groupEnd();
        }

        // 🎯 Filter Manajer (opsional)
        if (!empty($filterManajer)) {
            $clubModel->like('club.nama_manajer', $filterManajer);
        }

        // Pagination
        $perPage = 10;
        $data['club'] = $clubModel->paginate($perPage, 'club');
        $data['pager'] = $clubModel->pager;

        // Data tambahan
        $data['title'] = 'Data Club';
        $data['search'] = $search;
        $data['filterManajer'] = $filterManajer;
        $data['namaCabor'] = $this->caborModel->find($this->idCabor)['nama_cabor'] ?? '-';

        return view('admin_cabor/club/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Club';
        return view('admin_cabor/club/create', $data);
    }

    public function store()
    {
        $validation = $this->validate([
            'nama_club'   => 'required',
            // 'email'       => 'required|valid_email',
            'no_telepon'  => 'required',
            // 'alamat'      => 'required',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->clubModel->save([
            'nama_club'             => $this->request->getPost('nama_club'),
            // 'email'                 => $this->request->getPost('email'),
            'tempat_latihan'        => $this->request->getPost('tempat_latihan'),
            'no_telepon'            => $this->request->getPost('no_telepon'),
            'website'               => $this->request->getPost('website'),
            'tanggal_berdiri'       => $this->request->getPost('tanggal_berdiri'),
            'alamat'                => $this->request->getPost('alamat'),
            'nama_pemilik'          => $this->request->getPost('nama_pemilik'),
            'nama_manajer'          => $this->request->getPost('nama_manajer'),
            'nama_pelatih'          => $this->request->getPost('nama_pelatih'),
            'jumlah_anggota_aktif'  => $this->request->getPost('jumlah_anggota_aktif'),
            'jumlah_pelatih'        => $this->request->getPost('jumlah_pelatih'),
            'jumlah_tim'            => $this->request->getPost('jumlah_tim'),
            'id_cabor_utama'        => session()->get('id_cabor'),
            'created_at'            => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/admin-cabor/club')->with('success', 'Club berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $idCabor = session()->get('id_cabor');
        $club = $this->clubModel
            ->where('id_club', $id)
            ->where('id_cabor_utama', $idCabor)
            ->first();

        if (!$club) {
            return redirect()->to('/admin-cabor/club')->with('error', 'Data tidak ditemukan atau tidak diizinkan.');
        }

        $data = [
            'title' => 'Edit Club',
            'club'  => $club,
        ];

        return view('admin_cabor/club/edit', $data);
    }

    public function update($id)
    {
        $idCabor = session()->get('id_cabor');
        $club = $this->clubModel
            ->where('id_club', $id)
            ->where('id_cabor_utama', $idCabor)
            ->first();

        if (!$club) {
            return redirect()->to('/admin-cabor/club')->with('error', 'Tidak diizinkan mengubah data ini.');
        }

        $validation = $this->validate([
            'nama_club'   => 'required',
            // 'email'       => 'required|valid_email',
            'no_telepon'  => 'required',
            // 'alamat'      => 'required',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->clubModel->update($id, [
            'nama_club'             => $this->request->getPost('nama_club'),
            // 'email'                 => $this->request->getPost('email'),
            'tempat_latihan'        => $this->request->getPost('tempat_latihan'),
            'no_telepon'            => $this->request->getPost('no_telepon'),
            'website'               => $this->request->getPost('website'),
            'tanggal_berdiri'       => $this->request->getPost('tanggal_berdiri'),
            'alamat'                => $this->request->getPost('alamat'),
            'nama_pemilik'          => $this->request->getPost('nama_pemilik'),
            'nama_manajer'          => $this->request->getPost('nama_manajer'),
            'nama_pelatih'          => $this->request->getPost('nama_pelatih'),
            'jumlah_anggota_aktif'  => $this->request->getPost('jumlah_anggota_aktif'),
            'jumlah_pelatih'        => $this->request->getPost('jumlah_pelatih'),
            'jumlah_tim'            => $this->request->getPost('jumlah_tim'),
        ]);

        return redirect()->to('/admin-cabor/club')->with('success', 'Data club berhasil diperbarui.');
    }

    public function delete($id)
    {
        $idCabor = session()->get('id_cabor');
        $club = $this->clubModel
            ->where('id_club', $id)
            ->where('id_cabor_utama', $idCabor)
            ->first();

        if (!$club) {
            return redirect()->to('/admin-cabor/club')->with('error', 'Tidak diizinkan menghapus data ini.');
        }

        $this->clubModel->delete($id);

        return redirect()->to('/admin-cabor/club')->with('success', 'Data club berhasil dihapus.');
    }
}

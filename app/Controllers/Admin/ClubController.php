<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClubModel;
use App\Models\CaborModel;

class ClubController extends BaseController
{
    protected $clubModel;
    protected $caborModel;

    public function __construct()
    {
        $this->clubModel = new ClubModel();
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

        $clubQuery = $this->clubModel
            ->select('club.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = club.id_cabor_utama', 'left')
            ->orderBy('club.id_club', 'DESC');

        // 🔎 Filter pencarian
        if (!empty($search)) {
            $clubQuery->groupStart()
                    ->like('club.nama_club', $search)
                    ->orLike('club.nama_pemilik', $search)
                    ->groupEnd();
        }

        // 🏷️ Filter cabor
        if (!empty($caborFilter)) {
            $clubQuery->where('club.id_cabor_utama', $caborFilter);
        }

        // 📄 Pagination
        $perPage = 10; 
        $data['club'] = $clubQuery->paginate($perPage, 'club');
        $data['pager'] = $clubQuery->pager;

        // Tambahan untuk form filter
        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin/club/view_club', $data);
    }

    // Form Tambah
    public function create()
    {
        $data['cabor'] = $this->caborModel->findAll();
        return view('admin/club/create_club', $data);
    }

    // Simpan Data
    public function store()
    {
        $this->clubModel->save([
            'nama_club'           => $this->request->getPost('nama_club'),
            // 'email'               => $this->request->getPost('email'),
            'tempat_latihan' => $this->request->getPost('tempat_latihan'),
            'no_telepon'          => $this->request->getPost('no_telepon'),
            'website'             => $this->request->getPost('website'),
            'tanggal_berdiri'     => $this->request->getPost('tanggal_berdiri'),
            'alamat'              => $this->request->getPost('alamat'),
            'nama_pemilik'        => $this->request->getPost('nama_pemilik'),
            'nama_manajer'        => $this->request->getPost('nama_manajer'),
            'nama_pelatih'        => $this->request->getPost('nama_pelatih'),
            'id_cabor_utama'      => $this->request->getPost('id_cabor_utama'),
            'jumlah_anggota_aktif'=> $this->request->getPost('jumlah_anggota_aktif'),
            'jumlah_pelatih'      => $this->request->getPost('jumlah_pelatih'),
            'jumlah_tim'          => $this->request->getPost('jumlah_tim'),
        ]);

        $this->clearLandingCache(); 

        return redirect()->to('/admin/club')->with('success', 'Data club berhasil ditambahkan');
    }

    // Form Edit
    public function edit($id)
    {
        $data['club'] = $this->clubModel->find($id);
        $data['cabor'] = $this->caborModel->findAll();
        return view('admin/club/edit_club', $data);
    }

    // Update Data
    public function update($id)
    {
        $this->clubModel->update($id, [
            'nama_club'           => $this->request->getPost('nama_club'),
            // 'email'               => $this->request->getPost('email'),
            'tempat_latihan'      => $this->request->getPost('tempat_latihan'),

            'no_telepon'          => $this->request->getPost('no_telepon'),
            'website'             => $this->request->getPost('website'),
            'tanggal_berdiri'     => $this->request->getPost('tanggal_berdiri'),
            'alamat'              => $this->request->getPost('alamat'),
            'nama_pemilik'        => $this->request->getPost('nama_pemilik'),
            'nama_manajer'        => $this->request->getPost('nama_manajer'),
            'nama_pelatih'        => $this->request->getPost('nama_pelatih'),
            'id_cabor_utama'      => $this->request->getPost('id_cabor_utama'),
            'jumlah_anggota_aktif'=> $this->request->getPost('jumlah_anggota_aktif'),
            'jumlah_pelatih'      => $this->request->getPost('jumlah_pelatih'),
            'jumlah_tim'          => $this->request->getPost('jumlah_tim'),
        ]);

        $this->clearLandingCache(); // Hapus cache agar landing page terupdate

        return redirect()->to('/admin/club')->with('success', 'Data club berhasil diperbarui');
    }

    // Hapus Data
    public function delete($id)
    {
        $this->clubModel->delete($id);
        $this->clearLandingCache(); // Hapus cache agar landing page terupdate

        return redirect()->to('/admin/club')->with('success', 'Data club berhasil dihapus');
    }
}

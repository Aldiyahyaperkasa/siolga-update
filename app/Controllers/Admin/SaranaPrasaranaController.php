<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SaranaPrasaranaModel;

class SaranaPrasaranaController extends BaseController
{
    protected $saranaModel;

    public function __construct()
    {
        $this->saranaModel = new SaranaPrasaranaModel();
    }

    private function clearLandingCache()
    {
        $cache = \Config\Services::cache();
        $cache->delete('landing_page_html');
    }    

    public function index()
    {
        // Input dari form
        $search       = $this->request->getVar('search');
        $filterTipe   = $this->request->getVar('tipe');
        $filterLokasi = $this->request->getVar('lokasi');

        // Query dasar
        $saranaQuery = $this->saranaModel
            ->orderBy('id_sarana', 'DESC');

        // Filter pencarian (nama fasilitas)
        if (!empty($search)) {
            $saranaQuery->groupStart()
                        ->like('nama_fasilitas', $search)
                        ->groupEnd();
        }

        // Filter tipe fasilitas
        if (!empty($filterTipe)) {
            $saranaQuery->where('tipe_fasilitas', $filterTipe);
        }

        // Filter lokasi
        if (!empty($filterLokasi)) {
            $saranaQuery->where('lokasi', $filterLokasi);
        }

        // Pagination
        $perPage = 10;
        $data['sarana'] = $saranaQuery->paginate($perPage, 'sarana_prasarana');
        $data['pager']  = $saranaQuery->pager;

        // Data untuk value filter
        $data['search'] = $search;
        $data['filterTipe'] = $filterTipe;
        $data['filterLokasi'] = $filterLokasi;

        // Ambil daftar unik untuk dropdown filter
        $data['listTipe'] = $this->saranaModel->select('tipe_fasilitas')->distinct()->findAll();
        $data['listLokasi'] = $this->saranaModel->select('lokasi')->distinct()->findAll();

        return view('admin/sarana_prasarana/view_sarana_prasarana', $data);
    }

    public function create()
    {
        return view('admin/sarana_prasarana/create_sarana_prasarana');
    }

    public function store()
    {
        $gambar = $this->request->getFile('gambar');
        $namaFile = null;

        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $namaFile = $gambar->getRandomName();
            $gambar->move('uploads/sarana/', $namaFile);
        }

        $this->saranaModel->save([
            'nama_fasilitas' => $this->request->getPost('nama_fasilitas'),
            'tipe_fasilitas' => $this->request->getPost('tipe_fasilitas'),
            'lokasi'         => $this->request->getPost('lokasi'),
            'kepemilikan'    => $this->request->getPost('kepemilikan'),
            'gambar'         => $namaFile,
        ]);
        $cache = \Config\Services::cache();
        $cache->delete('landing_page_html');
        $this->clearLandingCache(); 
        return redirect()->to('admin/sarana-prasarana')->with('success', 'Data sarana & prasarana berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data['sarana'] = $this->saranaModel->find($id);

        if (!$data['sarana']) {
            return redirect()->to('admin/sarana-prasarana')->with('error', 'Data tidak ditemukan');
        }

        return view('admin/sarana_prasarana/edit_sarana_prasarana', $data);
    }

    public function update($id)
    {
        $gambar = $this->request->getFile('gambar');
        $dataLama = $this->saranaModel->find($id);
        $namaFile = $dataLama['gambar'] ?? null;

        // Jika ada file baru diupload
        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            // Hapus file lama
            if ($namaFile && file_exists('uploads/sarana/' . $namaFile)) {
                unlink('uploads/sarana/' . $namaFile);
            }

            $namaFile = $gambar->getRandomName();
            $gambar->move('uploads/sarana/', $namaFile);
        }

        $this->saranaModel->update($id, [
            'nama_fasilitas' => $this->request->getPost('nama_fasilitas'),
            'tipe_fasilitas' => $this->request->getPost('tipe_fasilitas'),
            'lokasi'         => $this->request->getPost('lokasi'),
            'kepemilikan'    => $this->request->getPost('kepemilikan'),
            'gambar'         => $namaFile,
        ]);

        // Bersihkan cache landing page agar data terbaru langsung muncul
        $cache = \Config\Services::cache();
        $cache->delete('landing_page_html');
        $this->clearLandingCache(); 
        return redirect()->to('admin/sarana-prasarana')->with('success', 'Data sarana & prasarana berhasil diperbarui!');
    }


    public function delete($id)
    {
        $data = $this->saranaModel->find($id);
        if ($data) {
            if ($data['gambar'] && file_exists('uploads/sarana/' . $data['gambar'])) {
                unlink('uploads/sarana/' . $data['gambar']);
            }
            $this->saranaModel->delete($id);
        }
        $cache = \Config\Services::cache();
        $cache->delete('landing_page_html');   
        $this->clearLandingCache();      
        return redirect()->to('admin/sarana-prasarana')->with('success', 'Data berhasil dihapus!');
    }
}

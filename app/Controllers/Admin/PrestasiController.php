<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PrestasiModel;
use App\Models\CaborModel;

class PrestasiController extends BaseController
{
    protected $prestasiModel;
    protected $caborModel;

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
    }

    private function clearLandingCache()
    {
        $cache = \Config\Services::cache();
        $cache->delete('landing_page_html');
    }
        
    public function index()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Akses ditolak.');
        }

        $search = $this->request->getVar('search');
        $caborFilter = $this->request->getVar('cabor');

        $prestasiQuery = $this->prestasiModel
            ->select('prestasi.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = prestasi.id_cabor', 'left')
            ->orderBy('prestasi.id_prestasi', 'DESC');

        if (!empty($search)) {
            $prestasiQuery->groupStart()
                ->like('prestasi.deskripsi', $search)
                ->orLike('prestasi.lokasi', $search)
                ->groupEnd();
        }

        if (!empty($caborFilter)) {
            $prestasiQuery->where('prestasi.id_cabor', $caborFilter);
        }

        $perPage = 10;
        $data['prestasi'] = $prestasiQuery->paginate($perPage, 'prestasi');
        $data['pager'] = $prestasiQuery->pager;

        $data['search'] = $search;
        $data['caborFilter'] = $caborFilter;
        $data['caborList'] = $this->caborModel->findAll();

        return view('admin/prestasi/view_prestasi', $data);
    }

    public function create()
    {
        $data = [
            'cabor' => $this->caborModel->findAll(),
            'levelList' => $this->levelList
        ];

        return view('admin/prestasi/create_prestasi', $data);
    }

    public function store()
    {
        $rules = [
            'deskripsi' => 'required',
            'lokasi'    => 'required',
            'id_cabor'  => 'required|integer',
            'level'     => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'foto' => [
                'rules' => 'permit_empty|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|max_size[foto,2048]',
                'errors' => [
                    'is_image' => 'File harus berupa gambar.',
                    'mime_in'  => 'Format foto harus JPG, JPEG, atau PNG.',
                    'max_size' => 'Ukuran foto maksimal 2MB.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $foto = $this->request->getFile('foto');
        $namaFile = null;

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFile = $foto->getRandomName();

            $uploadPath = FCPATH . 'uploads/prestasi';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $foto->move($uploadPath, $namaFile);
        }

        $this->prestasiModel->insert([
            'deskripsi' => $this->request->getPost('deskripsi'),
            'lokasi'    => $this->request->getPost('lokasi'),
            'foto'      => $namaFile,
            'level'     => $this->request->getPost('level'),
            'id_cabor'  => $this->request->getPost('id_cabor'),
        ]);
        $this->clearLandingCache(); 
        return redirect()->to('/admin/prestasi')->with('success', 'Data prestasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'prestasi' => $this->prestasiModel->find($id),
            'cabor' => $this->caborModel->findAll(),
            'levelList' => $this->levelList
        ];

        return view('admin/prestasi/edit_prestasi', $data);
    }

    public function update($id)
    {
        $prestasi = $this->prestasiModel->find($id);

        $rules = [
            'deskripsi' => 'required',
            'lokasi'    => 'required',
            'id_cabor'  => 'required|integer',
            'level'     => 'required|in_list[Daerah Level 1,Daerah Level 2,Nasional,Internasional]',
            'foto' => [
                'rules' => 'permit_empty|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|max_size[foto,2048]',
                'errors' => [
                    'is_image' => 'File harus berupa gambar.',
                    'mime_in'  => 'Format foto harus JPG, JPEG, atau PNG.',
                    'max_size' => 'Ukuran foto maksimal 2MB.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $foto = $this->request->getFile('foto');
        $namaFile = $prestasi['foto'];

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/prestasi/';
            
            if ($namaFile && file_exists($uploadPath . $namaFile)) {
                unlink($uploadPath . $namaFile);
            }
            
            $namaFile = $foto->getRandomName();
            $foto->move($uploadPath, $namaFile);
        }

        $this->prestasiModel->update($id, [
            'deskripsi' => $this->request->getPost('deskripsi'),
            'lokasi'    => $this->request->getPost('lokasi'),
            'foto'      => $namaFile,
            'level'     => $this->request->getPost('level'),
            'id_cabor'  => $this->request->getPost('id_cabor'),
        ]);
        $this->clearLandingCache(); 
        return redirect()->to('/admin/prestasi')->with('success', 'Data prestasi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $prestasi = $this->prestasiModel->find($id);

        if ($prestasi && $prestasi['foto'] && file_exists('uploads/prestasi/' . $prestasi['foto'])) {
            unlink('uploads/prestasi/' . $prestasi['foto']);
        }

        $this->prestasiModel->delete($id);
        $this->clearLandingCache(); 
        return redirect()->to('/admin/prestasi')->with('success', 'Data prestasi berhasil dihapus.');
    }
}
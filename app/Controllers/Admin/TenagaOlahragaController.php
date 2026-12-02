<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;

class TenagaOlahragaController extends BaseController
{
    protected $tenagaModel;
    protected $caborModel;

    public function __construct()
    {
        $this->tenagaModel = new TenagaOlahragaModel();
        $this->caborModel  = new CaborModel();        
    }

    // Generic filter by posisi
    private function filterByPosisi($posisi, $viewPath, $varName = 'tenaga')
    {
        $data[$varName] = $this->tenagaModel
                               ->select('tenaga_olahraga.*, cabor.kode_cabor, cabor.nama_cabor')
                               ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
                               ->where('posisi', $posisi)
                               ->orderBy('id_tenaga','DESC')
                               ->findAll();
        return view($viewPath, $data);
    }

    // Pelatih
    public function pelatih()
    {
        return $this->filterByPosisi('Pelatih', 'admin/tenaga_olahraga/pelatih/view_pelatih', 'pelatih');
    }

    // tambah pelatih
    public function createPelatih()
    {
        $data['cabor'] = $this->caborModel->findAll();
        return view('admin/tenaga_olahraga/pelatih/create_pelatih', $data);
    }    

    public function storePelatih()
    {
        $file = $this->request->getFile('sertifikat');
        $sertifikatName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $sertifikatName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $sertifikatName);
        }

        $this->tenagaModel->insert([
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'umur'          => $this->request->getPost('umur'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'posisi'        => 'Pelatih',
            'sertifikat'    => $sertifikatName
        ]);

        return redirect()->to('/admin/tenaga-olahraga/pelatih')->with('success', 'Data pelatih berhasil ditambahkan');
    }

    // Edit Pelatih
    public function editPelatih($id)
    {
        $data['pelatih'] = $this->tenagaModel->find($id);
        if(!$data['pelatih']){
            return redirect()->to('/admin/tenaga-olahraga/pelatih')->with('error','Data pelatih tidak ditemukan');
        }

        $data['cabor'] = $this->caborModel->findAll();
        return view('admin/tenaga_olahraga/pelatih/edit_pelatih', $data);
    }

    public function updatePelatih($id)
    {
        $pelatih = $this->tenagaModel->find($id);
        if(!$pelatih){
            return redirect()->to('/admin/tenaga-olahraga/pelatih')->with('error','Data pelatih tidak ditemukan');
        }

        $file = $this->request->getFile('sertifikat');
        $sertifikatName = $pelatih['sertifikat']; // default tetap sertifikat lama

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $sertifikatName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $sertifikatName);
            // hapus file lama kalau ada
            if(!empty($pelatih['sertifikat']) && file_exists(FCPATH.'uploads/sertifikat/'.$pelatih['sertifikat'])){
                unlink(FCPATH.'uploads/sertifikat/'.$pelatih['sertifikat']);
            }
        }

        $this->tenagaModel->update($id, [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'umur'          => $this->request->getPost('umur'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'sertifikat'    => $sertifikatName
        ]);

        return redirect()->to('/admin/tenaga-olahraga/pelatih')->with('success','Data pelatih berhasil diperbarui');
    }


    // ==========================================================
    // Asisten Pelatih
    public function asistenPelatih()
    {
        return $this->filterByPosisi('Asisten Pelatih', 'admin/tenaga_olahraga/asisten_pelatih/view_asisten_pelatih', 'asisten_pelatih');
    }

    public function createAsistenPelatih()
    {
        $data['cabor'] = $this->caborModel->findAll();
        return view('admin/tenaga_olahraga/asisten_pelatih/create_asisten_pelatih', $data);
    }

    public function storeAsistenPelatih()
    {
        $file = $this->request->getFile('sertifikat');
        $sertifikatName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $sertifikatName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $sertifikatName);
        }

        $this->tenagaModel->insert([
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'umur'          => $this->request->getPost('umur'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'posisi'        => 'Asisten Pelatih',
            'sertifikat'    => $sertifikatName
        ]);

        return redirect()->to('/admin/tenaga-olahraga/asisten-pelatih')->with('success', 'Data asisten pelatih berhasil ditambahkan');
    }

    public function editAsistenPelatih($id)
    {
        $asisten = $this->tenagaModel->find($id);
        if(!$asisten){
            return redirect()->to('/admin/tenaga-olahraga/asisten-pelatih')->with('error', 'Data tidak ditemukan');
        }

        $data['asisten'] = $asisten;
        $data['cabor']   = $this->caborModel->findAll();
        return view('admin/tenaga_olahraga/asisten_pelatih/edit_asisten_pelatih', $data);
    }

    public function updateAsistenPelatih($id)
    {
        $asisten = $this->tenagaModel->find($id);
        if(!$asisten){
            return redirect()->to('/admin/tenaga-olahraga/asisten-pelatih')->with('error', 'Data tidak ditemukan');
        }

        $file = $this->request->getFile('sertifikat');
        $sertifikatName = $asisten['sertifikat']; // default sertifikat lama

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $sertifikatName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $sertifikatName);
        }

        $this->tenagaModel->update($id, [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'umur'          => $this->request->getPost('umur'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'sertifikat'    => $sertifikatName
        ]);

        return redirect()->to('/admin/tenaga-olahraga/asisten-pelatih')->with('success', 'Data asisten pelatih berhasil diperbarui');
    }


    // ==========================================================
    // Wasit/Juri
    public function wasitJuri()
    {
        return $this->filterByPosisi('Wasit/Juri', 'admin/tenaga_olahraga/wasit_juri/view_wasit_juri', 'wasit');
    }

    public function createWasitJuri()
    {
        $data['cabor'] = $this->caborModel->findAll();
        return view('admin/tenaga_olahraga/wasit_juri/create_wasit_juri', $data);
    }

    public function storeWasitJuri()
    {
        $file = $this->request->getFile('sertifikat');
        $sertifikatName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $sertifikatName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $sertifikatName);
        }

        $this->tenagaModel->insert([
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'umur'          => $this->request->getPost('umur'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'posisi'        => 'Wasit/Juri',
            'sertifikat'    => $sertifikatName
        ]);

        return redirect()->to('/admin/tenaga-olahraga/wasit-juri')->with('success', 'Data wasit/juri berhasil ditambahkan');
    }

    public function editWasitJuri($id)
    {
        $data['wasit'] = $this->tenagaModel->find($id);
        $data['cabor'] = $this->caborModel->findAll();

        if (!$data['wasit']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data Wasit/Juri tidak ditemukan");
        }

        return view('admin/tenaga_olahraga/wasit_juri/edit_wasit_juri', $data);
    }

    public function updateWasitJuri($id)
    {
        $wasit = $this->tenagaModel->find($id);
        if (!$wasit) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data Wasit/Juri tidak ditemukan");
        }

        $file = $this->request->getFile('sertifikat');
        $sertifikatName = $wasit['sertifikat'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $sertifikatName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $sertifikatName);
        }

        $this->tenagaModel->update($id, [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'umur'          => $this->request->getPost('umur'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'sertifikat'    => $sertifikatName,
        ]);

        return redirect()->to('/admin/tenaga-olahraga/wasit-juri')->with('success', 'Data wasit/juri berhasil diperbarui');
    }



    // ==========================================================
    // Fisioterapis
    public function fisioterapis()
    {
        return $this->filterByPosisi('Fisioterapis', 'admin/tenaga_olahraga/fisioterapis/view_fisioterapis', 'fisioterapis');
    }

    public function createFisioterapis()
    {
        $data['cabor'] = $this->caborModel->findAll();
        return view('admin/tenaga_olahraga/fisioterapis/create_fisioterapis', $data);
    }

    public function storeFisioterapis()
    {
        $file = $this->request->getFile('sertifikat');
        $sertifikatName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $sertifikatName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $sertifikatName);
        }

        $this->tenagaModel->insert([
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'umur'          => $this->request->getPost('umur'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'posisi'        => 'Fisioterapis',
            'sertifikat'    => $sertifikatName
        ]);

        return redirect()->to('/admin/tenaga-olahraga/fisioterapis')->with('success', 'Data fisioterapis berhasil ditambahkan');
    }

    public function editFisioterapis($id)
    {
        $fisioterapis = $this->tenagaModel->find($id);
        if (!$fisioterapis) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data fisioterapis tidak ditemukan");
        }

        $data['fisioterapis'] = $fisioterapis;
        $data['cabor'] = $this->caborModel->findAll();

        return view('admin/tenaga_olahraga/fisioterapis/edit_fisioterapis', $data);
    }

    public function updateFisioterapis($id)
    {
        $fisioterapis = $this->tenagaModel->find($id);
        if (!$fisioterapis) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data fisioterapis tidak ditemukan");
        }

        $file = $this->request->getFile('sertifikat');
        $sertifikatName = $fisioterapis['sertifikat']; // default sertifikat lama

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $sertifikatName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $sertifikatName);
        }

        $this->tenagaModel->update($id, [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'umur'          => $this->request->getPost('umur'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'posisi'        => 'Fisioterapis',
            'sertifikat'    => $sertifikatName
        ]);

        return redirect()->to('/admin/tenaga-olahraga/fisioterapis')
                        ->with('success', 'Data fisioterapis berhasil diperbarui');
    }


    // ==========================================================
    // Pemandu Bakat
    public function pemanduBakat()
    {
        return $this->filterByPosisi('Pemandu Bakat', 'admin/tenaga_olahraga/pemandu_bakat/view_pemandu_bakat', 'pemandu_bakat');
    }

    public function createPemanduBakat()
    {
        $data['cabor'] = $this->caborModel->findAll();
        return view('admin/tenaga_olahraga/pemandu_bakat/create_pemandu_bakat', $data);
    }

    public function storePemanduBakat()
    {
        $file = $this->request->getFile('sertifikat');
        $sertifikatName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $sertifikatName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $sertifikatName);
        }

        $this->tenagaModel->insert([
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'umur'          => $this->request->getPost('umur'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'posisi'        => 'Pemandu Bakat',
            'sertifikat'    => $sertifikatName
        ]);

        return redirect()->to('/admin/tenaga-olahraga/pemandu-bakat')->with('success', 'Data pemandu bakat berhasil ditambahkan');
    }

    public function editPemanduBakat($id)
    {
        $data['pemandu'] = $this->tenagaModel->find($id);
        $data['cabor']   = $this->caborModel->findAll();

        if (!$data['pemandu']) {
            return redirect()->to('/admin/tenaga-olahraga/pemandu-bakat')->with('error', 'Data tidak ditemukan');
        }

        return view('admin/tenaga_olahraga/pemandu_bakat/edit_pemandu_bakat', $data);
    }

    public function updatePemanduBakat($id)
    {
        $file = $this->request->getFile('sertifikat');
        $sertifikatName = $this->request->getPost('sertifikat_lama');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $sertifikatName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $sertifikatName);
        }

        $this->tenagaModel->update($id, [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'umur'          => $this->request->getPost('umur'),
            'gender'        => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_cabor'      => $this->request->getPost('id_cabor'),
            'level'         => $this->request->getPost('level'),
            'posisi'        => 'Pemandu Bakat',
            'sertifikat'    => $sertifikatName
        ]);

        return redirect()->to('/admin/tenaga-olahraga/pemandu-bakat')->with('success', 'Data pemandu bakat berhasil diperbarui');
    }


    // List tenaga olahraga
    public function index()
    {
        $data['tenaga'] = $this->tenagaModel
                               ->select('tenaga_olahraga.*, cabor.nama_cabor')
                               ->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left')
                               ->findAll();
        return view('admin/tenaga_olahraga/view_tenaga_olahraga', $data);
    }

    // Form tambah
    // public function create()
    // {
    //     return view('admin/tenaga_olahraga/create_tenaga_olahraga');
    // }

    // // Simpan data
    // public function store()
    // {
    //     $this->tenagaModel->save([
    //         'nama_lengkap'       => $this->request->getPost('nama_lengkap'),
    //         'jenis_kelamin'      => $this->request->getPost('jenis_kelamin'),
    //         'tanggal_lahir'      => $this->request->getPost('tanggal_lahir'),
    //         'email'              => $this->request->getPost('email'),
    //         'no_telepon'         => $this->request->getPost('no_telepon'),
    //         'nama_organisasi'    => $this->request->getPost('nama_organisasi'),
    //         'periode'            => $this->request->getPost('periode'),
    //         'posisi'             => $this->request->getPost('posisi'),
    //         'spesialisasi'       => $this->request->getPost('spesialisasi'),
    //         'lokasi_kerja'       => $this->request->getPost('lokasi_kerja'),
    //         'kualifikasi'        => $this->request->getPost('kualifikasi'),
    //         'sertifikasi'        => $this->request->getPost('sertifikasi'),
    //         'tanggal_sertifikasi'=> $this->request->getPost('tanggal_sertifikasi'),
    //     ]);

    //     return redirect()->to('/admin/tenaga-olahraga')->with('success', 'Data tenaga olahraga berhasil ditambahkan');
    // }

    // // Form edit
    // public function edit($id)
    // {
    //     $data['tenaga'] = $this->tenagaModel->find($id);
    //     return view('admin/tenaga_olahraga/edit', $data);
    // }

    // // Update data
    // public function update($id)
    // {
    //     $this->tenagaModel->update($id, [
    //         'nama_lengkap'       => $this->request->getPost('nama_lengkap'),
    //         'jenis_kelamin'      => $this->request->getPost('jenis_kelamin'),
    //         'tanggal_lahir'      => $this->request->getPost('tanggal_lahir'),
    //         'email'              => $this->request->getPost('email'),
    //         'no_telepon'         => $this->request->getPost('no_telepon'),
    //         'nama_organisasi'    => $this->request->getPost('nama_organisasi'),
    //         'periode'            => $this->request->getPost('periode'),
    //         'posisi'             => $this->request->getPost('posisi'),
    //         'spesialisasi'       => $this->request->getPost('spesialisasi'),
    //         'lokasi_kerja'       => $this->request->getPost('lokasi_kerja'),
    //         'kualifikasi'        => $this->request->getPost('kualifikasi'),
    //         'sertifikasi'        => $this->request->getPost('sertifikasi'),
    //         'tanggal_sertifikasi'=> $this->request->getPost('tanggal_sertifikasi'),
    //     ]);

    //     return redirect()->to('/admin/tenaga-olahraga')->with('success', 'Data tenaga olahraga berhasil diperbarui');
    // }

    // Hapus data
    public function delete($id)
    {
        $this->tenagaModel->delete($id);
        return redirect()->to('/admin/tenaga-olahraga')->with('success', 'Data tenaga olahraga berhasil dihapus');
    }
}

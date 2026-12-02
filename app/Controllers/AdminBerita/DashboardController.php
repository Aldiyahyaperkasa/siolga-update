<?php

namespace App\Controllers\AdminBerita;

use App\Controllers\BaseController;
use CodeIgniter\Database\Exceptions\DatabaseException;

use App\Models\BeritaModel;

class DashboardController extends BaseController
{
    protected $beritaModel;
    protected $db;

    public function __construct()
    {
        $this->beritaModel = new BeritaModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Total Berita
        $totalBerita = $this->beritaModel->countAll();

        // Total Publish
        $totalPublish = $this->beritaModel
            ->where('status', 'publish')
            ->countAllResults();

        // Total Draft
        $totalDraft = $this->beritaModel
            ->where('status', 'draft')
            ->countAllResults();

        // Berita Terbaru (limit 3)
        $recentNews = $this->beritaModel
            ->orderBy('tanggal_publish', 'DESC')
            ->limit(3)
            ->findAll();

        // -------------------------------
        // GRAFIK JUMLAH BERITA 12 BULAN
        // -------------------------------
        $db = \Config\Database::connect();

        $grafikQuery = $db->query("
            SELECT 
                MONTH(tanggal_publish) AS bulan,
                COUNT(*) AS total
            FROM berita
            WHERE YEAR(tanggal_publish) = YEAR(CURDATE())
            GROUP BY MONTH(tanggal_publish)
        ")->getResultArray();

        // Buat array 12 bulan default 0
        $grafikLabel = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $grafikData  = array_fill(0, 12, 0);

        foreach ($grafikQuery as $row) {
            $grafikData[$row['bulan'] - 1] = (int) $row['total'];
        }

        // Kirim ke view
        $data = [
            'totalBerita'   => $totalBerita,
            'totalPublish'  => $totalPublish,
            'totalDraft'    => $totalDraft,
            'recentNews'    => $recentNews,
            'grafikLabel'   => $grafikLabel,
            'grafikData'    => $grafikData
        ];

        return view('admin_berita/dashboard', $data);
    }

    // === Daftar Berita ===
    public function daftar()
    {
        $search   = $this->request->getGet('search');
        $status   = $this->request->getGet('status');
        $perPage  = 10;

        $beritaModel = new BeritaModel();

        // ============= FILTER SEARCH =============
        if (!empty($search)) {
            $beritaModel = $beritaModel->groupStart()
                ->like('judul', $search)
                ->orLike('penulis', $search)
                ->groupEnd();
        }

        // ============= FILTER STATUS =============
        if (!empty($status)) {
            $beritaModel = $beritaModel->where('status', $status);
        }

        // ============= PAGINATION =============
        $data = [
            'search'     => $search,
            'status'     => $status,
            'berita'     => $beritaModel->orderBy('tanggal_publish', 'DESC')
                                        ->paginate($perPage, 'berita'),
            'pager'      => $beritaModel->pager,
        ];

        return view('admin_berita/daftar_berita', $data);
    }


    // === Tambah Berita (Form + Simpan) ===
    public function tambah()
    {
        return view('admin_berita/tambah_berita');
    }

    public function simpan()
    {
        $judul = $this->request->getPost('judul');
        $isi = $this->request->getPost('isi_berita');
        $status = $this->request->getPost('status');
        $url_eksternal = $this->request->getPost('url_eksternal');
        $sumber = $this->request->getPost('sumber');
        $penulis = "Admin Berita Dispora";
        $gambar = null;

        // Upload gambar jika ada
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {

            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/berita/', $newName);

            $sourcePath = FCPATH . 'uploads/berita/' . $newName;
            $mime = mime_content_type($sourcePath);

            $webpName = pathinfo($newName, PATHINFO_FILENAME) . '.webp';
            $webpPath = FCPATH . 'uploads/berita/' . $webpName;

            switch ($mime) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($sourcePath);
                    break;

                case 'image/png':
                    $image = imagecreatefrompng($sourcePath);

                    // Hilangkan transparansi PNG
                    $bg = imagecreatetruecolor(imagesx($image), imagesy($image));
                    $white = imagecolorallocate($bg, 255, 255, 255);
                    imagefill($bg, 0, 0, $white);
                    imagecopy($bg, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                    imagedestroy($image);
                    $image = $bg;
                    break;

                case 'image/webp':
                    $image = imagecreatefromwebp($sourcePath);
                    break;

                default:
                    throw new \Exception('Format gambar tidak didukung');
            }

            imagewebp($image, $webpPath, 80);
            imagedestroy($image);
            unlink($sourcePath);

            $gambar = $webpName;
        }

        try {
            $this->db->table('berita')->insert([
                'judul' => $judul,
                'isi_berita' => $isi,
                'gambar' => $gambar,
                'status' => $status,
                'penulis' => $penulis,
                'url_eksternal' => $url_eksternal,
                'sumber' => $sumber,
                'tanggal_publish' => date('Y-m-d H:i:s'),
            ]);

            $cache = \Config\Services::cache();
            $cache->delete('landing_page_html');

            return redirect()->to(base_url('admin-berita/daftar'))->with('success', 'Berita berhasil disimpan!');
        } catch (\Exception $e) {
            $cache = \Config\Services::cache();
            $cache->delete('landing_page_html');

            return redirect()->back()->with('error', 'Gagal menyimpan berita: ' . $e->getMessage());
        }
    }



    public function detail($id)
    {
        $data['berita'] = $this->db->table('berita')->where('id_berita', $id)->get()->getRowArray();
        return view('admin_berita/detail_berita', $data);
    }

    public function edit($id)
    {
        $data['berita'] = $this->db->table('berita')->where('id_berita', $id)->get()->getRowArray();
        return view('admin_berita/edit_berita', $data);
    }

    public function update($id)
    {
        $judul = $this->request->getPost('judul');
        $isi = $this->request->getPost('isi_berita');
        $status = $this->request->getPost('status');
        $url_eksternal = $this->request->getPost('url_eksternal');
        $sumber = $this->request->getPost('sumber');

        $berita = $this->db->table('berita')
            ->where('id_berita', $id)
            ->get()
            ->getRowArray();

        $gambar = $berita['gambar'];

        $file = $this->request->getFile('gambar');

        if ($file && $file->isValid() && !$file->hasMoved()) {

            $newName = $file->getRandomName();
            $uploadPath = FCPATH . 'uploads/berita/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $file->move($uploadPath, $newName);

            $sourcePath = $uploadPath . $newName;
            $mime = mime_content_type($sourcePath);

            $webpName = pathinfo($newName, PATHINFO_FILENAME) . '.webp';
            $webpPath = $uploadPath . $webpName;

            switch ($mime) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($sourcePath);
                    break;

                case 'image/png':
                    $image = imagecreatefrompng($sourcePath);

                    $bg = imagecreatetruecolor(imagesx($image), imagesy($image));
                    $white = imagecolorallocate($bg, 255, 255, 255);
                    imagefill($bg, 0, 0, $white);
                    imagecopy($bg, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                    imagedestroy($image);
                    $image = $bg;
                    break;

                case 'image/webp':
                    $image = imagecreatefromwebp($sourcePath);
                    break;

                default:
                    return redirect()->back()->with('error', 'Format gambar tidak didukung.');
            }

            imagewebp($image, $webpPath, 80);
            imagedestroy($image);

            unlink($sourcePath);

            if (!empty($gambar) && file_exists($uploadPath . $gambar)) {
                unlink($uploadPath . $gambar);
            }

            $gambar = $webpName;
        }

        $this->db->table('berita')->where('id_berita', $id)->update([
            'judul' => $judul,
            'isi_berita' => $isi,
            'status' => $status,
            'url_eksternal' => $url_eksternal,
            'sumber' => $sumber,
            'gambar' => $gambar,
        ]);

        $cache = \Config\Services::cache();
        $cache->delete('landing_page_html');

        return redirect()->to(base_url('admin-berita/daftar'))->with('success', 'Berita berhasil diperbarui!');
    }

    public function publish($id)
    {
        $this->db->table('berita')->where('id_berita', $id)->update(['status' => 'publish']);
        return redirect()->back()->with('success', 'Berita berhasil dipublish!');
    }

    public function draft($id)
    {
        $this->db->table('berita')->where('id_berita', $id)->update(['status' => 'draft']);
        return redirect()->back()->with('success', 'Berita diubah ke draft!');
    }

    public function hapus($id)
    {
        
        $this->db->table('berita')->where('id_berita', $id)->delete();
        $cache = \Config\Services::cache();
        $cache->delete('landing_page_html');

        return redirect()->back()->with('success', 'Berita berhasil dihapus!');
    }

}

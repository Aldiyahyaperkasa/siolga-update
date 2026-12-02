<?php

namespace App\Controllers;

use App\Models\BeritaModel;
use App\Models\SaranaPrasaranaModel;
use Config\Database;

class Home extends BaseController
{
    // Gunakan satu key cache yang konsisten
    private $cacheKey = 'siolga_landing_v5_prod';

    public function index()
    {
        $cache = \Config\Services::cache();

        // 1. Logika Cache: Jika bukan production, paksa re-render (null)
        $html = (ENVIRONMENT !== 'production') ? null : $cache->get($this->cacheKey);

        if (!$html) {
            $html = $this->renderLandingPage();
            // Simpan cache 24 jam. Invalidasi (hapus) dilakukan otomatis dari sisi Admin.
            $cache->save($this->cacheKey, $html, 86400);
        }

        // 2. Header Anti-Browser-Cache (PENTING agar data tidak stuck di browser user)
        return $this->response->setBody($html)
            ->setHeader('Cache-Control', 'public, max-age=3600, must-revalidate')
            ->setHeader('Pragma', 'no-cache')
            ->setHeader('Expires', '0');
    }

    /**
     * Memproses data database dan mengembalikan string HTML
     */
    private function renderLandingPage()
    {
        $db = Database::connect();

        // Optimasi: Ambil data ringkas
        $counts = [
            'atlet'    => $db->table('atlet')->countAllResults(),
            'cabor'    => $db->table('cabor')->countAllResults(),
            'prestasi' => $db->table('prestasi')->countAllResults(),
            'club'     => $db->table('club')->countAllResults(),
            'sarana'   => $db->table('sarana_prasarana')->countAllResults(),
            'tenaga_olahraga' => $db->table('tenaga_olahraga')->countAllResults(),
        ];

        $berita = (new BeritaModel())->where('status', 'publish')
            ->orderBy('tanggal_publish', 'DESC')
            ->limit(3)->findAll();

        $sarana = (new SaranaPrasaranaModel())->orderBy('created_at', 'DESC')->limit(6)->findAll();

        // Statistik
        $statistikCabor = $db->table('cabor')
            ->select('cabor.kode_cabor, COUNT(atlet.id_atlet) AS total_atlet')
            ->join('atlet', 'atlet.id_cabor = cabor.id_cabor', 'left')
            ->groupBy('cabor.id_cabor')->orderBy('cabor.kode_cabor', 'ASC')
            ->get()->getResultArray();
        
        $statistikClubCabor = $db->table('cabor')
            ->select('cabor.kode_cabor, COUNT(club.id_club) AS total_club')
            ->join('club', 'club.id_cabor_utama = cabor.id_cabor', 'left')
            ->groupBy('cabor.id_cabor')->orderBy('cabor.kode_cabor', 'ASC')
            ->get()->getResultArray();

        return view('landing_page', [
            'counts' => $counts,
            'berita' => $berita,
            'sarana' => $sarana,
            'statistikCabor' => $statistikCabor,
            'statistikClubCabor' => $statistikClubCabor,
            'atletLevel' => $this->getAtletStats($db),
            'tenagaLevel' => $this->getTenagaStats($db),
        ]);
    }

    private function getAtletStats($db) {
        $rows = $db->table('atlet')->select('level, COUNT(*) AS total')->groupBy('level')->get()->getResultArray();
        $res = ['Daerah Level 1' => 0, 'Daerah Level 2' => 0, 'Nasional' => 0, 'Internasional' => 0];
        foreach ($rows as $r) { if (isset($res[$r['level']])) $res[$r['level']] = $r['total']; }
        return $res;
    }

    private function getTenagaStats($db) {
        $levelTemplate = ['Daerah Level 1' => 0, 'Daerah Level 2' => 0, 'Nasional' => 0, 'Internasional' => 0];
        $tenagaLevel = [
            'Pelatih' => $levelTemplate, 
            'Asisten Pelatih' => $levelTemplate, 
            'Wasit/Juri' => $levelTemplate, 
            'Pemandu Bakat' => $levelTemplate
        ];
        $rows = $db->table('tenaga_olahraga')->select('posisi, level, COUNT(*) AS total')
            ->whereIn('posisi', array_keys($tenagaLevel))->groupBy('posisi, level')->get()->getResultArray();
        foreach ($rows as $row) { $tenagaLevel[$row['posisi']][$row['level']] = $row['total']; }
        return $tenagaLevel;
    }

    // --- METHOD PENDUKUNG (JANGAN DIHAPUS) ---

    public function clearCache()
    {
        \Config\Services::cache()->delete($this->cacheKey);
        return "Cache landing page berhasil dihapus!";
    }

    public function berita()
    {
        $berita = (new BeritaModel())->where('status', 'publish')->orderBy('tanggal_publish', 'DESC')->findAll();
        return view('berita/berita_lainnya', ['berita' => $berita]);
    }

    public function detail($id)
    {
        $berita = (new BeritaModel())->find($id);
        if (!$berita) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return view('berita/berita_detail', ['berita' => $berita]);
    }
}
<?php
namespace App\Controllers\AdminCabor;

use App\Controllers\BaseController;
use App\Models\AtletModel;
use App\Models\TenagaOlahragaModel;
use App\Models\PrestasiModel;
use App\Models\ClubModel;
use App\Models\SaranaPrasaranaModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $atletModel    = new AtletModel();
        $tenagaModel   = new TenagaOlahragaModel();
        $prestasiModel = new PrestasiModel();
        $clubModel     = new ClubModel();
        $saranaModel   = new SaranaPrasaranaModel();

        // Jika user adalah admin_cabor dan session menyimpan id_cabor, batasi ke cabor tersebut.
        $idCabor = session()->get('id_cabor') ?? null;

        $where = [];
        if (!empty($idCabor)) {
            $where = ['id_cabor' => $idCabor];
        }

        // Statistik utama (menghitung dengan filter jika ada)
        $data = [
            'jumlahAtlet'    => $atletModel->where($where)->countAllResults(),
            'jumlahTenaga'   => $tenagaModel->where($where)->countAllResults(),
            'jumlahPrestasi' => $prestasiModel->where($where)->countAllResults(),
            'jumlahClub'     => $clubModel->where($where ? ['id_cabor_utama' => $idCabor] : [])->countAllResults(),
            'jumlahSarana'   => $saranaModel->countAllResults(), // sarana tidak selalu per-cabor
            'activeCabor'    => $idCabor,
        ];

        // Ambil 5 prestasi terbaru (jika filter cabor ada, pakai itu)
        if ($idCabor) {
            $data['prestasiTerbaru'] = $prestasiModel->where('id_cabor', $idCabor)->orderBy('created_at', 'DESC')->findAll(5);
            $data['atletTerbaru'] = $atletModel->where('id_cabor', $idCabor)->orderBy('created_at', 'DESC')->findAll(5);
        } else {
            $data['prestasiTerbaru'] = $prestasiModel->orderBy('created_at', 'DESC')->findAll(5);
            $data['atletTerbaru'] = $atletModel->orderBy('created_at', 'DESC')->findAll(5);
        }

        // Grafik prestasi per tahun (filterable by cabor)
        $builder = $prestasiModel->select("YEAR(created_at) as tahun, COUNT(*) as total");
        if ($idCabor) {
            $builder->where('id_cabor', $idCabor);
        }
        $grafik = $builder->groupBy("YEAR(created_at)")->orderBy("tahun", "ASC")->findAll();

        // Pastikan selalu ada array (jika kosong, beri 0)
        $data['labels'] = array_map(function($r){ return $r['tahun']; }, $grafik);
        $data['chartData'] = array_map(function($r){ return (int)$r['total']; }, $grafik);

        // small summary text (hero)
        if ($idCabor) {
            $data['heroText'] = "Dashboard khusus Cabang Olahraga (ID: {$idCabor}) — ringkasan kinerja & data terkini.";
        } else {
            $data['heroText'] = "Dashboard Dispora Kutim — ringkasan kinerja & data terkini seluruh cabor.";
        }

        return view('admin_cabor/dashboard', $data);
    }
}

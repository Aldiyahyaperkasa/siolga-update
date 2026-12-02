<?php

namespace App\Controllers\Superadmin;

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

        // Statistik utama (semua cabor)
        $data = [
            'jumlahAtlet'    => $atletModel->countAllResults(),
            'jumlahTenaga'   => $tenagaModel->countAllResults(),
            'jumlahPrestasi' => $prestasiModel->countAllResults(),
            'jumlahClub'     => $clubModel->countAllResults(),
            'jumlahSarana'   => $saranaModel->countAllResults(),
            'activeCabor'    => null,
            'heroText'       => 'Dashboard Dispora Kutim — rangkuman keseluruhan data olahraga Kabupaten Kutai Timur.'
        ];

        // 5 prestasi & atlet terbaru dari seluruh cabor
        $data['prestasiTerbaru'] = $prestasiModel->orderBy('created_at', 'DESC')->findAll(5);
        $data['atletTerbaru'] = $atletModel
            ->select('atlet.*, cabor.nama_cabor')
            ->join('cabor', 'cabor.id_cabor = atlet.id_cabor')
            ->orderBy('atlet.created_at', 'DESC')
            ->findAll(5);

        // Grafik statistik prestasi per tahun
        $grafik = $prestasiModel->select("YEAR(created_at) as tahun, COUNT(*) as total")
                ->groupBy("YEAR(created_at)")
                ->orderBy("tahun", "ASC")
                ->findAll();

        $data['labels']    = array_column($grafik, 'tahun');
        $data['chartData'] = array_map('intval', array_column($grafik, 'total'));

        return view('superadmin/dashboard', $data);
    }
}

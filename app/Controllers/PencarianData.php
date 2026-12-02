<?php

namespace App\Controllers;
use App\Models\AtletModel;
use App\Models\TenagaOlahragaModel;
use App\Models\CaborModel;
use App\Models\PrestasiModel;
use App\Models\ClubModel;
use App\Models\SaranaPrasaranaModel;


class PencarianData extends BaseController
{
    public function index()
    {
        
        $atletModel = new AtletModel();
        $tenagaModel = new TenagaOlahragaModel();
        $prestasiModel = new PrestasiModel();
        $clubModel = new ClubModel();
        $saranaModel = new SaranaPrasaranaModel();
        $caborModel = new CaborModel();
        
        $search = $this->request->getVar('search');
        $filterCabor = $this->request->getVar('cabor');
        $filterPosisi = $this->request->getVar('posisi');
        $tipe = $this->request->getVar('tipe');
        $filterLevel = $this->request->getVar('level');
        
        $perPage = 10; 
        
        // Pagination
        $pageAtlet = $this->request->getVar('page_atlet') ?? 1;
        $pageTenaga = $this->request->getVar('page_tenaga') ?? 1;
        $pagePrestasi = $this->request->getVar('page_prestasi') ?? 1;
        $pageClub = $this->request->getVar('page_club') ?? 1;
        $pageSarana = $this->request->getVar('page_sarana') ?? 1;
        
        $hasFilter = $filterCabor || $filterPosisi || $filterLevel;
        // Default tampilkan semua
        $data['showAtlet'] = true;
        $data['showTenaga'] = true;
        $data['showPrestasi'] = true;
        $data['showClub'] = true;
        $data['showSarana'] = true;

        if ($filterPosisi === 'Atlet') {
            $data['showAtlet'] = true;
            $data['showTenaga'] = false;
            $data['showPrestasi'] = false;
            $data['showClub'] = false;
            $data['showSarana'] = false;
        }

        if ($filterPosisi && $filterPosisi !== 'Atlet') {
            $data['showAtlet'] = false;
            $data['showTenaga'] = true;
            $data['showPrestasi'] = false;
            $data['showClub'] = false;
            $data['showSarana'] = false;
        }
                
        if ($hasFilter && !$filterPosisi) {
            $data['showClub'] = false;
            $data['showSarana'] = false;
        }

        // Filter tampilan berdasarkan tipe (klik dari statistik)
        if ($tipe) {
            $data['showAtlet'] = $tipe === 'atlet';
            $data['showTenaga'] = $tipe === 'tenaga';
            $data['showPrestasi'] = $tipe === 'prestasi';
            $data['showClub'] = $tipe === 'club';
            $data['showSarana'] = $tipe === 'sarana';
        }

        // Query atlet 
        $queryAtlet = $atletModel->join('cabor', 'cabor.id_cabor = atlet.id_cabor', 'left');

        if ($search) {
            $queryAtlet->like('atlet.nama_lengkap', $search);
        }

        if ($filterCabor) {
            $queryAtlet->where('atlet.id_cabor', $filterCabor);
        }

        if ($filterLevel) {
            $queryAtlet->where('atlet.level', $filterLevel);
        }

        $data['atlet'] = $queryAtlet->paginate($perPage, 'atlet');
        $data['pagerAtlet'] = $atletModel->pager;


        // Query tenaga olahraga 
        $queryTenaga = $tenagaModel->join('cabor', 'cabor.id_cabor = tenaga_olahraga.id_cabor', 'left');
        if ($search) $queryTenaga->like('tenaga_olahraga.nama_lengkap', $search);
        if ($filterCabor) $queryTenaga->where('tenaga_olahraga.id_cabor', $filterCabor);
        if ($filterPosisi) $queryTenaga->where('tenaga_olahraga.posisi', $filterPosisi);
        if ($filterLevel) $queryTenaga->where('tenaga_olahraga.level', $filterLevel);
        $data['tenaga'] = $queryTenaga->paginate($perPage, 'tenaga');
        $data['pagerTenaga'] = $tenagaModel->pager;

        // Query prestasi 
        $queryPrestasi = $prestasiModel->join('cabor', 'cabor.id_cabor = prestasi.id_cabor', 'left');

        if ($search) {
            $queryPrestasi->like('prestasi.deskripsi', $search);
        }

        if ($filterCabor) {
            $queryPrestasi->where('prestasi.id_cabor', $filterCabor);
        }

        if ($filterLevel) {
            $queryPrestasi->where('prestasi.level', $filterLevel);
        }

        $data['prestasi'] = $queryPrestasi->paginate($perPage, 'prestasi');
        $data['pagerPrestasi'] = $prestasiModel->pager;


        // Query club (JOIN ke cabor utama)
        $queryClub = $clubModel
            ->select('club.*, cabor.nama_cabor')
            ->join('cabor', 'cabor.id_cabor = club.id_cabor_utama', 'left');

        if ($search) {
            $queryClub->like('club.nama_club', $search);
        }

        if ($filterCabor) {
            $queryClub->where('club.id_cabor_utama', $filterCabor);
        }

        $data['club'] = $queryClub->paginate($perPage, 'club');
        $data['pagerClub'] = $clubModel->pager;


        //  Query sarana 
        $querySarana = $saranaModel;
        if ($search) $querySarana->like('nama_fasilitas', $search);
        $data['sarana'] = $querySarana->paginate($perPage, 'sarana');
        $data['pagerSarana'] = $saranaModel->pager;

        // Filter dropdown 
        $data['cabor'] = $caborModel
            ->orderBy('nama_cabor', 'ASC')
            ->findAll();

        $data['posisiList'] = [
            'Asisten Pelatih',
            'Fisioterapis',
            'Pelatih',
            'Pemandu Bakat',
            'Wasit/Juri',
        ];

        $data['levelList'] = [
            'Daerah Level 1',
            'Daerah Level 2',
            'Internasional',
            'Nasional',
        ];

        return view('pencarian_data/index', $data);
    }

}

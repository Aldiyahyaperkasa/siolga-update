<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Pager extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Templates
     * --------------------------------------------------------------------------
     *
     * Pagination links are rendered out using views to configure their
     * appearance. This array contains aliases and the view names to
     * use when rendering the links.
     *
     * Within each view, the Pager object will be available as $pager,
     * and the desired group as $pagerGroup;
     *
     * @var array<string, string>
     */
    public array $templates = [
        'default_full'   => 'CodeIgniter\Pager\Views\default_full',
        'default_simple' => 'CodeIgniter\Pager\Views\default_simple',
        'default_head'   => 'CodeIgniter\Pager\Views\default_head',
        'custom_tailwind' => 'App\Views\Pager\custom_tailwind',
        'users_pagination' => 'App\Views\Pager\Admin\users_pagination',
        'atlet_pagination' => 'App\Views\Pager\Admin\atlet_pagination',
        'pelatih_pagination' => 'App\Views\Pager\Admin\pelatih_pagination',
        'asisten_pelatih_pagination' => 'App\Views\Pager\Admin\asisten_pelatih_pagination',
        'wasit_pagination' => 'App\Views\Pager\Admin\wasit_pagination',
        'fisioterapis_pagination' => 'App\Views\Pager\Admin\fisioterapis_pagination',
        'pemandu_bakat_pagination' => 'App\Views\Pager\Admin\pemandu_bakat_pagination',
        'prestasi_pagination' => 'App\Views\Pager\Admin\prestasi_pagination',
        'club_pagination' => 'App\Views\Pager\Admin\club_pagination',
        'sarana_prasarana_pagination' => 'App\Views\Pager\Admin\sarana_prasarana_pagination',



        'atlet_pagination' => 'App\Views\Pager\Admin_Cabor\atlet_pagination',
        'pelatih_pagination' => 'App\Views\Pager\Admin_Cabor\pelatih_pagination',
        'asisten_pelatih_pagination' => 'App\Views\Pager\Admin_Cabor\asisten_pelatih_pagination',
        'wasit_juri_pagination' => 'App\Views\Pager\Admin_Cabor\wasit_juri_pagination',
        'fisioterapis_pagination' => 'App\Views\Pager\Admin_Cabor\fisioterapis_pagination',
        'pemandu_bakat_pagination' => 'App\Views\Pager\Admin_Cabor\pemandu_bakat_pagination',
        'prestasi_pagination' => 'App\Views\Pager\Admin_Cabor\prestasi_pagination',
        'club_pagination' => 'App\Views\Pager\Admin_Cabor\club_pagination',



        'berita_pagination' => 'App\Views\Pager\Admin_Berita\berita_pagination',
    ];

    /**
     * --------------------------------------------------------------------------
     * Items Per Page
     * --------------------------------------------------------------------------
     *
     * The default number of results shown in a single page.
     */
    public int $perPage = 20;
}

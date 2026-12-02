<?php

namespace App\Controllers;

class Sitemap extends BaseController
{
    public function index()
    {
        header('Content-Type: application/xml; charset=UTF-8');

        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        echo '<url>
                <loc>https://siolga-dispora.kutaitimurkab.go.id/</loc>
                <changefreq>weekly</changefreq>
                <priority>1.0</priority>
              </url>';

        echo '<url>
                <loc>https://siolga-dispora.kutaitimurkab.go.id/profil</loc>
                <changefreq>monthly</changefreq>
                <priority>0.8</priority>
              </url>';

        echo '<url>
                <loc>https://siolga-dispora.kutaitimurkab.go.id/berita</loc>
                <changefreq>daily</changefreq>
                <priority>0.9</priority>
              </url>';

        echo '</urlset>';
    }
}


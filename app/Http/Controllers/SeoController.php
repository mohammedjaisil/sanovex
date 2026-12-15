<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use App\Support\Seo;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $lastmod = date('Y-m-d', filemtime(config_path('site.php')));

        $pages = [
            ['', '1.0', 'weekly'],
            ['about', '0.8', 'monthly'],
            ['products', '0.9', 'weekly'],
            ['quality', '0.7', 'monthly'],
            ['market-presence', '0.6', 'monthly'],
            ['why-sanovex', '0.6', 'monthly'],
            ['business-opportunities', '0.8', 'monthly'],
            ['careers', '0.7', 'weekly'],
            ['contact', '0.8', 'yearly'],
            ['privacy-policy', '0.2', 'yearly'],
            ['disclaimer', '0.2', 'yearly'],
            ['terms', '0.2', 'yearly'],
        ];
        foreach (array_keys(Catalog::segments()) as $slug) {
            $pages[] = ["products/$slug", '0.8', 'monthly'];
        }

        $xml = view('seo.sitemap', [
            'urls' => array_map(fn ($p) => ['loc' => Seo::url($p[0]), 'priority' => $p[1], 'changefreq' => $p[2], 'lastmod' => $lastmod], $pages),
        ])->render();

        return response('<?xml version="1.0" encoding="UTF-8"?>'."\n".$xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $lines = app()->environment('production')
            ? ['User-agent: *', 'Allow: /', 'Disallow: /contact?', '', 'Sitemap: '.Seo::url('sitemap.xml')]
            : ['# Non-production environment: keep out of search indexes.', 'User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}

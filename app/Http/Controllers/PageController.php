<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $seo = Seo::make(
            config('site.name'),
            'Sanovex Biologicals is an emerging Indian pharmaceutical company developing and marketing quality medicine brands across cardiovascular, diabetic, gastrointestinal, nutritional, pain management and anti-infective therapy.',
            '/'
        );

        return view('pages.home', ['seo' => $seo, 'segments' => Catalog::segments(), 'brandCount' => Catalog::brandCount()]);
    }

    public function about(): View
    {
        $seo = Seo::make(
            'About us',
            'Who we are: a Bengaluru pharmaceutical company built by professionals with over a decade of collective experience in pharmaceutical trade, distribution and institutional supplies.',
            'about'
        )->breadcrumbs([['About us', 'about']]);

        return view('pages.about', compact('seo'));
    }

    public function products(): View
    {
        $seo = Seo::make(
            'Pharmaceutical products & brands',
            'Browse the Sanovex Biologicals brand portfolio: '.Catalog::brandCount().' branded formulations across seven therapeutic segments including Sanostat, Telmivex, Sano Glip, Pantova and Pregavex NT.',
            'products'
        )->breadcrumbs([['Products', 'products']])
            ->addSchema(Seo::drugList('Sanovex Biologicals brand portfolio', Catalog::brands(), 'products'));

        return view('pages.products', ['seo' => $seo, 'segments' => Catalog::segments(), 'brands' => Catalog::brands()]);
    }

    public function segment(string $slug): View
    {
        $segment = Catalog::segment($slug) ?? abort(404);
        $names = collect($segment['brands'])->pluck('name')->join(', ', ' and ');

        $seo = Seo::make(
            $segment['name'].' brands',
            $segment['summary'].' Sanovex Biologicals brands in this segment: '.$names.'.',
            "products/$slug"
        )->breadcrumbs([['Products', 'products'], [$segment['name'], "products/$slug"]])
            ->addSchema(Seo::drugList($segment['name'].' brands', $segment['brands'], "products/$slug"));

        return view('pages.segment', ['seo' => $seo, 'segment' => $segment, 'segments' => Catalog::segments()]);
    }

    public function quality(): View
    {
        $seo = Seo::make(
            'Quality assurance',
            'Quality is our commitment. How Sanovex Biologicals approaches regulatory compliance, formulation consistency, traceability, storage, packaging accuracy and continuous improvement.',
            'quality'
        )->breadcrumbs([['Quality assurance', 'quality']]);

        return view('pages.quality', compact('seo'));
    }

    public function market(): View
    {
        $seo = Seo::make(
            'Market presence',
            'Building a strong pharmaceutical presence across India through distributors, stockists, pharmacies, hospitals, healthcare professionals and business associates.',
            'market-presence'
        )->breadcrumbs([['Market presence', 'market-presence']]);

        return view('pages.market', compact('seo'));
    }

    public function why(): View
    {
        $seo = Seo::make(
            'Why choose Sanovex',
            'The Sanovex advantage: experienced leadership, a quality-focused approach, a growing brand portfolio, market understanding, professional integrity and a long-term vision.',
            'why-sanovex'
        )->breadcrumbs([['Why Sanovex', 'why-sanovex']]);

        return view('pages.why', compact('seo'));
    }

    public function business(): View
    {
        $seo = Seo::make(
            'Business opportunities for distributors & partners',
            'Grow with Sanovex. Distributor, stockist, institutional and business associate partnerships with an emerging Indian pharmaceutical company.',
            'business-opportunities'
        )->breadcrumbs([['Business opportunities', 'business-opportunities']]);

        return view('pages.business', compact('seo'));
    }

    public function careers(): View
    {
        $seo = Seo::make(
            'Careers in pharmaceutical sales & marketing',
            'Build your career with Sanovex Biologicals. Opportunities in pharmaceutical sales and marketing, medical representatives, business development, product management and more.',
            'careers'
        )->breadcrumbs([['Careers', 'careers']]);

        return view('pages.careers', compact('seo'));
    }

    public function privacy(): View
    {
        $seo = Seo::make('Privacy policy', 'How Sanovex Biologicals collects, uses and protects personal information shared through this website.', 'privacy-policy')
            ->breadcrumbs([['Privacy policy', 'privacy-policy']]);

        return view('pages.legal.privacy', compact('seo'));
    }

    public function disclaimer(): View
    {
        $seo = Seo::make('Disclaimer', 'Information on this website is for general informational purposes and is not a substitute for professional medical advice.', 'disclaimer')
            ->breadcrumbs([['Disclaimer', 'disclaimer']]);

        return view('pages.legal.disclaimer', compact('seo'));
    }

    public function terms(): View
    {
        $seo = Seo::make('Terms & conditions', 'Terms governing use of the Sanovex Biologicals website and its content.', 'terms')
            ->breadcrumbs([['Terms & conditions', 'terms']]);

        return view('pages.legal.terms', compact('seo'));
    }
}

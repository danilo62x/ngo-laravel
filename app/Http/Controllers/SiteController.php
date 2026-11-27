<?php

namespace App\Http\Controllers;

use App\Support\NgData;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function campaigns(): View
    {
        return view('pages.campaigns', ['pageTitle' => __('Campanhas')]);
    }

    public function campaign(string $slug): View
    {
        $campaign = NgData::findCampaign($slug);

        return view('pages.campaign', [
            'pageTitle' => $campaign['title'] ?? __('Campanha'),
            'campaign' => $campaign,
            'slug' => $slug,
        ]);
    }

    public function transparency(): View
    {
        return view('pages.transparency', ['pageTitle' => __('Transparência')]);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => __('Sobre')]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => __('Contato')]);
    }
}

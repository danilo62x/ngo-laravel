<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated NGO management area (mirrors ngo/react src/pages/app).
 * Data is rendered client-side from the Alpine ng-ngo store (window.NG).
 */
class AppNgoController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function campaigns(): View
    {
        return view('pages.app.campaigns', ['pageTitle' => 'Campanhas']);
    }

    public function donations(): View
    {
        return view('pages.app.donations', ['pageTitle' => 'Doações']);
    }

    public function donors(): View
    {
        return view('pages.app.donors', ['pageTitle' => 'Doadores']);
    }

    public function projects(): View
    {
        return view('pages.app.projects', ['pageTitle' => 'Projetos']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}

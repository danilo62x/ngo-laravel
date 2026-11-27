<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DonateController extends Controller
{
    /**
     * Donation flow: amount → data → payment → confirmation.
     * All state lives client-side (Alpine ng-donate store + the page x-data);
     * the optional ?c=slug query param seeds the campaign.
     */
    public function show(): View
    {
        return view('pages.donate', ['pageTitle' => __('Doar')]);
    }
}

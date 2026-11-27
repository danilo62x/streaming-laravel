<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated management app (dashboard + analytics + settings).
 * Content/subscribers CRUD-like screens live in AppCatalogController.
 */
class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Visão geral']);
    }

    public function audience(): View
    {
        return view('pages.app.audience', ['pageTitle' => 'Audiência']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}

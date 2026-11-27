<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Admin content + subscribers management. Like the React app, all mutations
 * (add / edit / publish / remove) happen in the Alpine catalog store against
 * window.ST data — the controller just renders the management shells.
 */
class AppCatalogController extends Controller
{
    public function content(): View
    {
        return view('pages.app.content', ['pageTitle' => 'Conteúdo']);
    }

    public function subscribers(): View
    {
        return view('pages.app.subscribers', ['pageTitle' => 'Assinantes']);
    }
}

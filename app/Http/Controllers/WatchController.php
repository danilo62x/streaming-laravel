<?php

namespace App\Http\Controllers;

use App\Support\StData;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Consumer-facing streaming site (catalog browsing + playback).
 *
 * The heavy lifting (filtering, related titles, continue-watching) is done
 * client-side in window.stHelpers so the catalog stays reactive to the Alpine
 * catalog store; controllers only resolve the slug + seed the page title.
 */
class WatchController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function browse(Request $request): View
    {
        return view('pages.browse', [
            'pageTitle' => 'Explorar catálogo',
            'initialQuery' => (string) $request->query('q', ''),
            'initialGenre' => (string) $request->query('genre', ''),
            'initialType' => (string) $request->query('type', ''),
            'initialSort' => (string) $request->query('sort', 'relevance'),
        ]);
    }

    public function title(string $slug): View
    {
        $title = StData::findTitle($slug);
        abort_if($title === null || $title['status'] !== 'published', 404);

        return view('pages.title', [
            'pageTitle' => $title['name'],
            'title' => $title,
        ]);
    }

    public function watch(string $slug): View
    {
        $title = StData::findTitle($slug);
        abort_if($title === null || $title['status'] !== 'published', 404);

        return view('pages.watch', [
            'pageTitle' => $title['name'],
            'title' => $title,
            'episodeId' => (string) request()->query('ep', ''),
        ]);
    }

    public function myList(): View
    {
        return view('pages.my-list', ['pageTitle' => 'Minha lista']);
    }

    public function plans(): View
    {
        return view('pages.plans', ['pageTitle' => 'Planos']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Realisation;
use App\Models\Service;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index()
    {
        $realisations = Realisation::all();
        $services = Service::all();
        $offres = Offre::whereDate('deadline', '>=', now())
                       ->orWhereNull('deadline')
                       ->get();

        return response()->view('sitemap.index', [
            'realisations' => $realisations,
            'services'     => $services,
            'offres'       => $offres,
        ])->header('Content-Type', 'text/xml');
    }
}

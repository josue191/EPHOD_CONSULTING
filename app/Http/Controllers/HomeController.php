<?php

namespace App\Http\Controllers;

use App\Models\Realisation;
use App\Models\Service;
use App\Models\Partenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Home / Accueil Data
     */
    public function index()
    {
        $latestProjects = Cache::remember('home_latest_projects', 3600, function () {
            return Realisation::where('status', 'COMPLETED')
                              ->orderBy('created_at', 'desc')
                              ->take(3)
                              ->get();
        });

        $services = Cache::remember('home_services', 3600, function () {
            return Service::take(6)->get();
        });

        $partners = Cache::remember('home_partners', 3600, function () {
            return Partenaire::all();
        });

        return compact('latestProjects', 'services', 'partners');
    }
}

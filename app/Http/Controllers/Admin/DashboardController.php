<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Realisation;
use App\Models\Offre;
use App\Models\Service;
use App\Models\Consultant;
use App\Models\Partenaire;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Admin Dashboard Overview
     */
    public function index()
    {
        $stats = [
            'projets' => Realisation::count(),
            'projets_en_cours' => Realisation::where('status', 'IN_PROGRESS')->count(),
            'offres' => Offre::count(),
            'services' => Service::count(),
            'experts' => Consultant::count(),
            'partenaires' => Partenaire::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}

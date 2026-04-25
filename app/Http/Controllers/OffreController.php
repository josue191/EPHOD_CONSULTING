<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use Illuminate\Http\Request;

class OffreController extends Controller
{
    /**
     * Offre d'emploi (Public list)
     */
    public function indexPublic()
    {
        $offres = Offre::where('deadline', '>=', now())
                       ->orWhereNull('deadline')
                       ->orderBy('created_at', 'desc')
                       ->get();
        return compact('offres');
    }

    /**
     * Show a single job offer by ID (Public)
     */
    public function showPublic($id)
    {
        $offre = Offre::findOrFail($id);
        return compact('offre');
    }

    /**
     * Admin Index
     */
    public function index()
    {
        $offres = Offre::all();
        return compact('offres');
    }

    /**
     * Store a new offer.
     */
    public function store(Request $request)
    {
        $request->validate([
            'position_fr' => 'required|string|max:255',
        ]);

        return Offre::create($request->all());
    }

    /**
     * Remove an offer.
     */
    public function destroy(Offre $offre)
    {
        $offre->delete();
    }
}

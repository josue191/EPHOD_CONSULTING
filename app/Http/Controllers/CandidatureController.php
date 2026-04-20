<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidatureController extends Controller
{
    /**
     * Store a newly created resource in storage.
     * POST /offres-d-emploi/{id}/postuler
     */
    public function store(Request $request, $id)
    {
        $offre = Offre::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'lettre' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $cvPath = $request->file('cv')->store('candidatures/cvs', 'public');
        $lettrePath = $request->hasFile('lettre') ? $request->file('lettre')->store('candidatures/lettres', 'public') : null;

        $candidature = Candidature::create([
            'offre_id' => $offre->id,
            'nom' => $request->nom,
            'email' => $request->email,
            'cv_path' => $cvPath,
            'lettre_path' => $lettrePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Candidature soumise avec succès.',
            'candidature' => $candidature
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use Illuminate\Http\Request;

class CandidatureController extends Controller
{
    /**
     * Display a listing of the candidatures.
     */
    public function index()
    {
        $candidatures = Candidature::with('offre')->latest()->get();
        return view('admin.candidatures.index', compact('candidatures'));
    }

    /**
     * Display the specified candidature.
     */
    public function show(Candidature $candidature)
    {
        return view('admin.candidatures.show', compact('candidature'));
    }

    /**
     * Remove the specified candidature from storage.
     */
    public function destroy(Candidature $candidature)
    {
        $candidature->delete();
        return redirect()->route('admin.candidatures.index')->with('success', 'Candidature supprimée avec succès.');
    }
}

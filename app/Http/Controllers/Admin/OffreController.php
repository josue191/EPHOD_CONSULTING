<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offre;
use Illuminate\Http\Request;
use App\Http\Requests\StoreOffreRequest;
use App\Http\Requests\UpdateOffreRequest;

class OffreController extends Controller
{
    public function index()
    {
        $offres = Offre::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.offres.index', compact('offres'));
    }

    public function create()
    {
        return view('admin.offres.create');
    }

    public function store(StoreOffreRequest $request)
    {
        Offre::create($request->validated());

        return redirect()->route('admin.offres.index')->with('success', 'Offre d\'emploi publiée avec succès.');
    }

    public function edit(Offre $offre)
    {
        return view('admin.offres.edit', compact('offre'));
    }

    public function update(UpdateOffreRequest $request, Offre $offre)
    {
        $offre->update($request->validated());

        return redirect()->route('admin.offres.index')->with('success', 'Offre d\'emploi mise à jour avec succès.');
    }

    public function destroy(Offre $offre)
    {
        $offre->delete();
        return redirect()->route('admin.offres.index')->with('success', 'Offre d\'emploi supprimée.');
    }
}

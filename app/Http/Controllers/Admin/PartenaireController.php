<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partenaire;
use App\Traits\HandlesUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Http\Requests\StorePartenaireRequest;
use App\Http\Requests\UpdatePartenaireRequest;

class PartenaireController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        $partenaires = Partenaire::paginate(15);
        return view('admin.partenaires.index', compact('partenaires'));
    }

    public function create()
    {
        return view('admin.partenaires.create');
    }

    public function store(StorePartenaireRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $this->uploadFile($request->file('logo'), 'partners');
        }

        Partenaire::create($data);
        Cache::forget('home_partners');

        return redirect()->route('admin.partenaires.index')->with('success', 'Partenaire ajouté.');
    }

    public function edit(Partenaire $partenaire)
    {
        return view('admin.partenaires.edit', compact('partenaire'));
    }

    public function update(UpdatePartenaireRequest $request, Partenaire $partenaire)
    {
        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            $this->deleteFile($partenaire->logo_path);
            $data['logo_path'] = $this->uploadFile($request->file('logo'), 'partners');
        }

        $partenaire->update($data);
        Cache::forget('home_partners');

        return redirect()->route('admin.partenaires.index')->with('success', 'Partenaire mis à jour avec succès.');
    }

    public function destroy(Partenaire $partenaire)
    {
        $this->deleteFile($partenaire->logo_path);
        $partenaire->delete();
        Cache::forget('home_partners');

        return redirect()->route('admin.partenaires.index')->with('success', 'Partenaire supprimé.');
    }
}

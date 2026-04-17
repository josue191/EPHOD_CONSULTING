<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Realisation;
use App\Traits\HandlesUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Http\Requests\StoreRealisationRequest;
use App\Http\Requests\UpdateRealisationRequest;

class RealisationController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        $realisations = Realisation::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.realisations.index', compact('realisations'));
    }

    public function create()
    {
        return view('admin.realisations.create');
    }

    public function store(StoreRealisationRequest $request)
    {
        $data = $request->except(['image', 'pdf_file']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->uploadFile($request->file('image'), 'projects/images');
        }

        if ($request->hasFile('pdf_file')) {
            $data['pdf_path'] = $this->uploadFile($request->file('pdf_file'), 'projects/documents');
        }

        Realisation::create($data);
        Cache::forget('home_latest_projects');

        return redirect()->route('admin.realisations.index')->with('success', 'Réalisation ajoutée avec succès.');
    }

    public function edit(Realisation $realisation)
    {
        return view('admin.realisations.edit', compact('realisation'));
    }

    public function update(UpdateRealisationRequest $request, Realisation $realisation)
    {
        $data = $request->except(['image', 'pdf_file']);

        if ($request->hasFile('image')) {
            $this->deleteFile($realisation->image_path);
            $data['image_path'] = $this->uploadFile($request->file('image'), 'projects/images');
        }

        if ($request->hasFile('pdf_file')) {
            $this->deleteFile($realisation->pdf_path);
            $data['pdf_path'] = $this->uploadFile($request->file('pdf_file'), 'projects/documents');
        }

        $realisation->update($data);
        Cache::forget('home_latest_projects');

        return redirect()->route('admin.realisations.index')->with('success', 'Réalisation mise à jour avec succès.');
    }

    public function destroy(Realisation $realisation)
    {
        $this->deleteFile($realisation->image_path);
        $this->deleteFile($realisation->pdf_path);
        $realisation->delete();
        Cache::forget('home_latest_projects');

        return redirect()->route('admin.realisations.index')->with('success', 'Projet supprimé.');
    }
}

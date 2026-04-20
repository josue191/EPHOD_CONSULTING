<?php

namespace App\Http\Controllers;

use App\Models\Realisation;
use App\Traits\HandlesUploads;
use Illuminate\Http\Request;

class RealisationController extends Controller
{
    use HandlesUploads;

    /**
     * Nos Réalisations (Terminées)

     */
    public function indexComplet()
    {
        $realisations = Realisation::where('status', 'COMPLETED')->get();
        return compact('realisations');
    }

    /**
     * En Cours de Réalisation
     */
    public function indexEnCours()
    {
        $realisations = Realisation::where('status', 'IN_PROGRESS')->get();
        return compact('realisations');
    }

    /**
     * Display a listing of all for the admin.
     */
    public function index()
    {
        $realisations = Realisation::all();
        return view('admin.realisations.index', compact('realisations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.realisations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title_fr' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
            'pdf_file' => 'nullable|mimes:pdf|max:5120', // 5MB max for PDF
        ]);

        $data = $request->all();

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $data['image_path'] = $this->uploadFile($request->file('image'), 'projects/images');
        }

        // Handle PDF Upload
        if ($request->hasFile('pdf_file')) {
            $data['pdf_path'] = $this->uploadFile($request->file('pdf_file'), 'projects/documents');
        }

        Realisation::create($data);

        return redirect()->route('realisations.index')->with('success', 'Réalisation créée avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Realisation $realisation)
    {
        // Delete associated files using the trait
        $this->deleteFile($realisation->image_path);
        $this->deleteFile($realisation->pdf_path);

        $realisation->delete();

        return redirect()->route('realisations.index')->with('success', 'Réalisation supprimée !');
    }
}


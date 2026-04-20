<?php

namespace App\Http\Controllers;

use App\Models\Consultant;
use App\Traits\HandlesUploads;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    use HandlesUploads;

    /**
     * Qui Sommes Nous / Team

     */
    public function index()
    {
        $consultants = Consultant::orderBy('nom', 'asc')->get();
        return compact('consultants');
    }

    /**
     * Store new consultant.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'poste_fr' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->uploadFile($request->file('photo'), 'consultants');
        }

        return Consultant::create($data);
    }

    /**
     * Delete consultant.
     */
    public function destroy(Consultant $consultant)
    {
        $this->deleteFile($consultant->photo_path);
        $consultant->delete();
    }
}


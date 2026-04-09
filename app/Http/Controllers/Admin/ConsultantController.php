<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultant;
use App\Traits\HandlesUploads;
use Illuminate\Http\Request;
use App\Http\Requests\StoreConsultantRequest;
use App\Http\Requests\UpdateConsultantRequest;

class ConsultantController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        $consultants = Consultant::orderBy('nom', 'asc')->paginate(15);
        return view('admin.consultants.index', compact('consultants'));
    }

    public function create()
    {
        return view('admin.consultants.create');
    }

    public function store(StoreConsultantRequest $request)
    {
        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->uploadFile($request->file('photo'), 'consultants');
        }

        Consultant::create($data);

        return redirect()->route('admin.consultants.index')->with('success', 'Membre d\'équipe ajouté avec succès.');
    }

    public function edit(Consultant $consultant)
    {
        return view('admin.consultants.edit', compact('consultant'));
    }

    public function update(UpdateConsultantRequest $request, Consultant $consultant)
    {
        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $this->deleteFile($consultant->photo_path);
            $data['photo_path'] = $this->uploadFile($request->file('photo'), 'consultants');
        }

        $consultant->update($data);

        return redirect()->route('admin.consultants.index')->with('success', 'Membre d\'équipe mis à jour avec succès.');
    }

    public function destroy(Consultant $consultant)
    {
        $this->deleteFile($consultant->photo_path);
        $consultant->delete();

        return redirect()->route('admin.consultants.index')->with('success', 'Consultant supprimé.');
    }
}

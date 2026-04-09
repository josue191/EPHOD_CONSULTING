<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of services (Backend logic).
     */
    public function index()
    {
        $services = Service::all();
        // Since we are doing "Backend only", I'm assuming you'll use this data in your own views later.
        return compact('services');
    }

    /**
     * Store a new service.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title_fr' => 'required|string|max:255',
        ]);

        $service = Service::create($request->all());

        return $service;
    }

    /**
     * Remove the specified service.
     */
    public function destroy(Service $service)
    {
        $service->delete();
    }
}

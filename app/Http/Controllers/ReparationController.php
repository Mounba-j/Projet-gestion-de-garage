<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Vehicule;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReparationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reparations = Reparation::with('vehicule')->get();
        return view('reparation.index', compact('reparations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vehicules = Vehicule::all();
        $techniciens = \App\Models\Technicien::all();
        return view('reparation.create', compact('vehicules', 'techniciens'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicules_id' => 'required|exists:vehicules,id',
            'date' => 'required|date',
            'description' => 'required|string',
            'techniciens' => 'array',
            'techniciens.*' => 'exists:techniciens,id',
        ]);

        $reparation = Reparation::create([
            'vehicules_id' => $validated['vehicules_id'],
            'date' => $validated['date'],
            'description' => $validated['description'],
        ]);

        if (!empty($validated['techniciens'])) {
            $reparation->techniciens()->attach($validated['techniciens']);
        }

        return redirect('/reparations')->with('success', 'Réparation créée avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reparation $reparation)
    {
        return view('reparation.show', compact('reparation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reparation $reparation)
    {
        $vehicules = Vehicule::all();
        $techniciens = \App\Models\Technicien::all();
        return view('reparation.edit', compact('reparation', 'vehicules', 'techniciens'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reparation $reparation)
    {
        $validated = $request->validate([
            'vehicules_id' => 'exists:vehicules,id',
            'date' => 'date',
            'description' => 'string',
            'techniciens' => 'array',
            'techniciens.*' => 'exists:techniciens,id',
        ]);

        $reparation->update([
            'vehicules_id' => $validated['vehicules_id'],
            'date' => $validated['date'],
            'description' => $validated['description'],
        ]);

        // Sync technicians (detach old ones and attach new ones)
        if (isset($validated['techniciens'])) {
            $reparation->techniciens()->sync($validated['techniciens']);
        } else {
            $reparation->techniciens()->detach();
        }

        return redirect('/reparations')->with('success', 'Réparation modifiée avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reparation $reparation)
    {
        $reparation->delete();
        return redirect('/reparations')->with('success', 'Réparation supprimée avec succès!');
    }
}

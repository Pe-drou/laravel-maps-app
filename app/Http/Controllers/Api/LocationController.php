<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    // Listar todos os locais (JSON)
    public function index()
    {
        $locations = Location::all();
        return response()->json($locations);
    }

    // Criar novo local (JSON)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100'
        ]);

        $location = Location::create($request->all());
        return response()->json($location, 201);
    }

    // Mostrar local específico (JSON)
    public function show($id)
    {
        $location = Location::findOrFail($id);
        return response()->json($location);
    }

    // Atualizar local (JSON)
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100'
        ]);

        $location = Location::findOrFail($id);
        $location->update($request->all());
        return response()->json($location);
    }

    // Excluir local (JSON)
    public function destroy($id)
    {
        $location = Location::findOrFail($id);
        $location->delete();
        return response()->json(null, 204);
    }
}
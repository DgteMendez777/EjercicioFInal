<?php

namespace App\Http\Controllers;

use App\Models\Pronostico;
use Illuminate\Http\Request;

class PronosticoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pronosticos = Pronostico::all();
        return response()->json($pronosticos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'cantidad_estimada' => 'required|integer|min:0'
        ]);

        try {
            $pronostico = Pronostico::create($validated);
            return response()->json($pronostico, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'No se pudo crear el pronóstico', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pronostico $pronostico)
    {
        return response()->json($pronostico);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pronostico $pronostico)
    {
        $validated = $request->validate([
            'fecha' => 'sometimes|date',
            'cantidad_estimada' => 'sometimes|integer|min:0'
        ]);

        try {
            $pronostico->update($validated);
            return response()->json($pronostico);
        } catch (\Exception $e) {
            return response()->json(['error' => 'No se pudo actualizar el pronóstico', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pronostico $pronostico)
    {
        try {
            $pronostico->delete();
            return response()->json(['message' => 'Pronóstico eliminado'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'No se pudo eliminar', 'details' => $e->getMessage()], 500);
        }
    }
}

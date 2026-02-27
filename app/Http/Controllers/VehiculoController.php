<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $vehiculos = Vehiculo::all();
    return view('vehiculos.index', compact('vehiculos'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return view('vehiculos.create');
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'marca' => 'required|string|max:100',
        'modelo' => 'required|string|max:100',
        'anio' => 'required|integer|min:1900|max:' . date('Y'),
        'color' => 'required|string|max:50',
        'precio' => 'required|numeric|min:0'
    ]);

    Vehiculo::create($request->all());

    return redirect()->route('vehiculos.index')
        ->with('success', 'Vehículo creado correctamente');
}

    /**
     * Display the specified resource.
     */
    public function show(Vehiculo $vehiculo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $vehiculo = Vehiculo::findOrFail($id);
    return view('vehiculos.edit', compact('vehiculo'));
}
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'marca' => 'required|string|max:100',
        'modelo' => 'required|string|max:100',
        'anio' => 'required|integer|min:1900|max:' . date('Y'),
        'color' => 'required|string|max:50',
        'precio' => 'required|numeric|min:0'
    ]);

    $vehiculo = Vehiculo::findOrFail($id);
    $vehiculo->update($request->all());

    return redirect()->route('vehiculos.index')
        ->with('success', 'Vehículo actualizado correctamente');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $vehiculo = Vehiculo::findOrFail($id);
    $vehiculo->delete();

    return redirect()->route('vehiculos.index')
        ->with('success', 'Vehículo eliminado correctamente');
}
}

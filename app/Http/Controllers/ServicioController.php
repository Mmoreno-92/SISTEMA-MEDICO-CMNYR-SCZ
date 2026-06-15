<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servicio;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $servicios = Servicio::orderBy('id', 'desc')->get();

    return view('servicio.index', compact('servicios'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('servicio.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([

        'codigo' => 'required|unique:servicios,codigo',

        'nombre' => 'required|unique:servicios,nombre',

        'descripcion' => 'nullable',

        'estado' => 'required'

    ]);

    Servicio::create([

        'codigo' => strtoupper($request->codigo),

        'nombre' => strtoupper($request->nombre),

        'descripcion' => $request->descripcion,

        'estado' => $request->estado

    ]);

    return redirect()
            ->route('servicio.index')
            ->with('success', 'Servicio registrado correctamente');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
 public function edit(Servicio $servicio)
{
    return view('servicio.edit', compact('servicio'));
}

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, Servicio $servicio)
{
    $request->validate([

        'codigo' => 'required|unique:servicios,codigo,' . $servicio->id,

        'nombre' => 'required|unique:servicios,nombre,' . $servicio->id,

        'descripcion' => 'nullable',

        'estado' => 'required'

    ]);

    $servicio->update([

        'codigo' => strtoupper($request->codigo),

        'nombre' => strtoupper($request->nombre),

        'descripcion' => $request->descripcion,

        'estado' => $request->estado

    ]);

    return redirect()
            ->route('servicio.index')
            ->with('success', 'Servicio actualizado correctamente');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy(Servicio $servicio)
{
    $nuevoEstado = $servicio->estado == 'ACTIVO'
        ? 'INACTIVO'
        : 'ACTIVO';

    $servicio->update([

        'estado' => $nuevoEstado

    ]);

    return redirect()
            ->route('servicio.index')
            ->with('success', 'Estado del servicio actualizado correctamente');
}
}

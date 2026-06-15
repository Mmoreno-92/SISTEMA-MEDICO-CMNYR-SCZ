<?php

namespace App\Http\Controllers;

use App\Models\Recurso;
use App\Models\Servicio;
use Illuminate\Http\Request;

class RecursoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recursos = Recurso::with('servicio')
                    ->orderBy('id', 'desc')
                    ->get();

        return view('recurso.index', compact('recursos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $servicios = Servicio::where('estado', 'ACTIVO')
                        ->orderBy('nombre')
                        ->get();

        return view('recurso.create', compact('servicios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            'servicio_id' => 'required|exists:servicios,id',

            'codigo' => 'required|string|max:255|unique:recursos,codigo',

            'nombre' => 'required|string|max:255',

            'tipo' => 'required|in:EQUIPO,INFRAESTRUCTURA',

            'descripcion' => 'nullable|string',

        ]);

        Recurso::create([

            'servicio_id' => $request->servicio_id,

            'codigo' => strtoupper($request->codigo),

            'nombre' => strtoupper($request->nombre),

            'tipo' => $request->tipo,

            'descripcion' => $request->descripcion
                ? strtoupper($request->descripcion)
                : null,

            'estado' => 'ACTIVO'

        ]);

        return redirect()
                ->route('recurso.index')
                ->with('success', 'Recurso registrado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recurso $recurso)
    {
        $servicios = Servicio::where('estado', 'ACTIVO')
                        ->orderBy('nombre')
                        ->get();

        return view('recurso.edit', compact(

            'recurso',
            'servicios'

        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recurso $recurso)
    {
        $request->validate([

            'servicio_id' => 'required|exists:servicios,id',

            'codigo' => 'required|string|max:255|unique:recursos,codigo,' . $recurso->id,

            'nombre' => 'required|string|max:255',

            'tipo' => 'required|in:EQUIPO,INFRAESTRUCTURA',

            'descripcion' => 'nullable|string',

            'estado' => 'required|in:ACTIVO,INACTIVO'

        ]);

        $recurso->update([

            'servicio_id' => $request->servicio_id,

            'codigo' => strtoupper($request->codigo),

            'nombre' => strtoupper($request->nombre),

            'tipo' => $request->tipo,

            'descripcion' => $request->descripcion
                ? strtoupper($request->descripcion)
                : null,

            'estado' => $request->estado

        ]);

        return redirect()
                ->route('recurso.index')
                ->with('success', 'Recurso actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recurso $recurso)
    {
        $nuevoEstado = $recurso->estado === 'ACTIVO'
            ? 'INACTIVO'
            : 'ACTIVO';

        $recurso->update([

            'estado' => $nuevoEstado

        ]);

        return redirect()
                ->route('recurso.index')
                ->with(

                    'success',

                    $nuevoEstado === 'ACTIVO'
                        ? 'Recurso activado correctamente.'
                        : 'Recurso desactivado correctamente.'

                );
    }
}
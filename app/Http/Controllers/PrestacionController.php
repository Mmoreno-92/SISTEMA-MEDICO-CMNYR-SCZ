<?php

namespace App\Http\Controllers;

use App\Models\Prestacion;
use App\Models\Servicio;
use Illuminate\Http\Request;

class PrestacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prestaciones = Prestacion::with('servicio')
                            ->orderBy('id', 'desc')
                            ->get();

        return view('prestacion.index', compact('prestaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $servicios = Servicio::where('estado', 'ACTIVO')
                        ->orderBy('nombre')
                        ->get();

        return view('prestacion.create', compact('servicios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            'servicio_id' => 'required|exists:servicios,id',

            'codigo' => 'required|string|max:255|unique:prestaciones,codigo',

            'nombre' => 'required|string|max:255',

            'descripcion' => 'nullable|string',

            'duracion_estimada_minutos' => 'required|integer|min:1',

            'precio' => 'required|numeric|min:0'

        ]);

        Prestacion::create([

            'servicio_id' => $request->servicio_id,

            'codigo' => strtoupper($request->codigo),

            'nombre' => strtoupper($request->nombre),

            'descripcion' => $request->descripcion
                ? strtoupper($request->descripcion)
                : null,

            'duracion_estimada_minutos' => $request->duracion_estimada_minutos,

            'precio' => $request->precio,

            'estado' => 'ACTIVO'

        ]);

        return redirect()
                ->route('prestacion.index')
                ->with('success', 'Prestación registrada correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestacion $prestacion)
    {
        $servicios = Servicio::where('estado', 'ACTIVO')
                        ->orderBy('nombre')
                        ->get();

        return view('prestacion.edit', compact(

            'prestacion',
            'servicios'

        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prestacion $prestacion)
    {
        $request->validate([

            'servicio_id' => 'required|exists:servicios,id',

            'codigo' => 'required|string|max:255|unique:prestaciones,codigo,' . $prestacion->id,

            'nombre' => 'required|string|max:255',

            'descripcion' => 'nullable|string',

            'duracion_estimada_minutos' => 'required|integer|min:1',

            'precio' => 'required|numeric|min:0',

            'estado' => 'required|in:ACTIVO,INACTIVO'

        ]);

        $prestacion->update([

            'servicio_id' => $request->servicio_id,

            'codigo' => strtoupper($request->codigo),

            'nombre' => strtoupper($request->nombre),

            'descripcion' => $request->descripcion
                ? strtoupper($request->descripcion)
                : null,

            'duracion_estimada_minutos' => $request->duracion_estimada_minutos,

            'precio' => $request->precio,

            'estado' => $request->estado

        ]);

        return redirect()
                ->route('prestacion.index')
                ->with('success', 'Prestación actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prestacion $prestacion)
    {
        $nuevoEstado = $prestacion->estado === 'ACTIVO'
            ? 'INACTIVO'
            : 'ACTIVO';

        $prestacion->update([

            'estado' => $nuevoEstado

        ]);

        return redirect()
                ->route('prestacion.index')
                ->with(

                    'success',

                    $nuevoEstado === 'ACTIVO'
                        ? 'Prestación activada correctamente.'
                        : 'Prestación desactivada correctamente.'

                );
    }



    
}


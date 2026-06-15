<?php

namespace App\Http\Controllers;

use App\Models\Recurso;
use App\Models\Prestacion;
use Illuminate\Http\Request;

class RecursoPrestacionController extends Controller
{
    /**
     * Mostrar matriz operativa
     */
    public function index(Request $request)
    {
        $recursos = Recurso::with('servicio')
                        ->where('estado', 'ACTIVO')
                        ->orderBy('nombre')
                        ->get();

        $recursoSeleccionado = null;

        $prestaciones = collect();

        if ($request->recurso_id) {

            $recursoSeleccionado = Recurso::with('prestaciones')
                                    ->find($request->recurso_id);

            if ($recursoSeleccionado) {

                $prestaciones = Prestacion::where(

                        'servicio_id',

                        $recursoSeleccionado->servicio_id

                    )
                    ->where('estado', 'ACTIVO')
                    ->orderBy('nombre')
                    ->get();
            }
        }

        return view(

            'recurso_prestacion.index',

            compact(

                'recursos',
                'recursoSeleccionado',
                'prestaciones'

            )

        );
    }

    /**
     * Guardar configuraciones
     */
    public function update(Request $request)
    {
        $request->validate([

            'recurso_id' => 'required|exists:recursos,id'

        ]);

        $recurso = Recurso::findOrFail($request->recurso_id);

        $prestaciones = $request->prestaciones ?? [];

        /*
        |--------------------------------------------------------------------------
        | SINCRONIZAR
        |--------------------------------------------------------------------------
        */

        $recurso->prestaciones()->sync($prestaciones);

        return redirect()
                ->back()
                ->with(

                    'success',

                    'Prestaciones configuradas correctamente.'

                );
    }
}
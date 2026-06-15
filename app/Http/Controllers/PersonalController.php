<?php

namespace App\Http\Controllers;

use App\Models\Personal;
use App\Models\Servicio;

use Illuminate\Http\Request;

class PersonalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personales = Personal::with('servicios')
                            ->orderBy('nombres')
                            ->get();

        return view(

            'personal.index',

            compact('personales')

        );
    }

    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $servicios = Servicio::where('estado', 'ACTIVO')
                    ->orderBy('nombre')
                    ->get();

    return view(
        'personal.create',
        compact('servicios')
    );
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDACIÓN
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'carnet' => 'required|unique:personals,carnet',

            'nombres' => 'required',

            'tipo_personal' => 'required',

            'servicios' => 'required|array',

            'servicios.*' => 'exists:servicios,id'

        ]);

        /*
        |--------------------------------------------------------------------------
        | CREAR PERSONAL
        |--------------------------------------------------------------------------
        */

        $personal = Personal::create([

            'carnet' => $request->carnet,

            'nombres' => $request->nombres,

            'apellido_paterno' => $request->apellido_paterno,

            'apellido_materno' => $request->apellido_materno,

            'estado_civil' => $request->estado_civil,

            'tipo_personal' => $request->tipo_personal,

            'especialidad' => $request->especialidad,

            'telefono' => $request->telefono,

            'direccion' => $request->direccion,

            'activo' => 1

        ]);

        /*
        |--------------------------------------------------------------------------
        | ASIGNAR SERVICIOS
        |--------------------------------------------------------------------------
        */

        $personal->servicios()->attach(

            $request->servicios

        );

        return redirect()
                ->route('personal.index')
                ->with(

                    'success',

                    'Personal registrado correctamente.'

                );
    }

    /**
     * Display the specified resource.
     */
    public function show(Personal $personal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personal $personal)
    {
        $servicios = Servicio::where('estado', 'ACTIVO')
                            ->orderBy('nombre')
                            ->get();

        return view(

            'personal.edit',

            compact(

                'personal',
                'servicios'

            )

        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        Personal $personal
    )
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDACIÓN
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'carnet' => 'required|unique:personals,carnet,' . $personal->id,

            'nombres' => 'required',

            'tipo_personal' => 'required',

            'servicios' => 'required|array',

            'servicios.*' => 'exists:servicios,id'

        ]);

        /*
        |--------------------------------------------------------------------------
        | ACTUALIZAR PERSONAL
        |--------------------------------------------------------------------------
        */

        $personal->update([

            'carnet' => $request->carnet,

            'nombres' => $request->nombres,

            'apellido_paterno' => $request->apellido_paterno,

            'apellido_materno' => $request->apellido_materno,

            'estado_civil' => $request->estado_civil,

            'tipo_personal' => $request->tipo_personal,

            'especialidad' => $request->especialidad,

            'telefono' => $request->telefono,

            'direccion' => $request->direccion

        ]);

        /*
        |--------------------------------------------------------------------------
        | ACTUALIZAR SERVICIOS
        |--------------------------------------------------------------------------
        */

        $personal->servicios()->sync(

            $request->servicios

        );

        return redirect()
                ->route('personal.index')
                ->with(

                    'success',

                    'Personal actualizado correctamente.'

                );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personal $personal)
    {
        /*
        |--------------------------------------------------------------------------
        | DESACTIVAR PERSONAL
        |--------------------------------------------------------------------------
        */
  $personal->update([

        'activo' => !$personal->activo

    ]);

    return redirect()
            ->route('personal.index')
            ->with(

                'success',

                $personal->activo
                    ? 'Personal activado correctamente.'
                    : 'Personal desactivado correctamente.'

            );
    }
}
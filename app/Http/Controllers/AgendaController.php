<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Paciente;
use App\Models\Personal;
use App\Models\Servicio;
use App\Models\Recurso;
use App\Models\Prestacion;

use Illuminate\Http\Request;

use Carbon\Carbon;

class AgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $agendas = Agenda::with([

            'paciente',
            'personal',
            'servicio',
            'recurso',
            'prestacion'

        ])
        ->orderBy('fecha_atencion', 'desc')
        ->orderBy('hora_inicio', 'desc')
        ->get();

        return view(
            'agenda.index',
            compact('agendas')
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
            'agenda.create',
            compact('servicios')
        );
    }

    /**
     * Buscar paciente por carnet
     * AJAX
     */
    public function buscarPaciente($carnet)
    {
        $paciente = Paciente::where('carnet', $carnet)
                            ->first();

        if (!$paciente)
        {
            return response()->json([

                'success' => false

            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | NOMBRE COMPLETO
        |--------------------------------------------------------------------------
        */

        $nombreCompleto = trim(

            $paciente->nombre1 . ' ' .
            $paciente->nombre2 . ' ' .
            $paciente->nombre3 . ' ' .
            $paciente->apellido_paterno . ' ' .
            $paciente->apellido_materno

        );

        /*
        |--------------------------------------------------------------------------
        | EDAD
        |--------------------------------------------------------------------------
        */

        $edad = Carbon::parse(
                    $paciente->fecha_nacimiento
                )->age;

        return response()->json([

            'success' => true,

            'paciente' => [

                'id' => $paciente->id,

                'carnet' => $paciente->carnet,

                'nombre_completo' => $nombreCompleto,

                'seguro' => $paciente->seguro_id,

                'edad' => $edad,

                'sexo' => $paciente->sexo,

                'his' => $paciente->codigo_his

            ]

        ]);
    }

    /**
     * Obtener personal por servicio
     * AJAX
     */
    public function obtenerPersonales($servicio_id)
    {
        $personales = Personal::whereHas(

                            'servicios',

                            function ($query) use ($servicio_id) {

                                $query->where(

                                    'servicios.id',

                                    $servicio_id

                                );

                            }

                        )

                        ->where('activo', 1)

                        ->orderBy('nombres')

                        ->get();

        return response()->json($personales);
    }

    /**
     * Obtener recursos por servicio
     * AJAX
     */
    public function obtenerRecursos($servicio_id)
    {
        $recursos = Recurso::where(

                            'servicio_id',
                            $servicio_id

                        )

                        ->where('estado', 'ACTIVO')

                        ->orderBy('nombre')

                        ->get();

        return response()->json($recursos);
    }

    /**
     * Obtener prestaciones por recurso
     * AJAX
     */
    public function obtenerPrestaciones($recurso_id)
    {
        $recurso = Recurso::with('prestaciones')
                        ->findOrFail($recurso_id);

        $prestaciones = $recurso->prestaciones()

                                ->where(
                                    'prestaciones.estado',
                                    'ACTIVO'
                                )

                                ->orderBy('nombre')

                                ->get();

        return response()->json($prestaciones);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDACION
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'paciente_id' => 'required',

            'carnet' => 'required',

            'nombre_completo' => 'required',

            'edad' => 'required',

            'sexo' => 'required',

            'personal_id' => 'nullable',

            'servicio_id' => 'required',

            'recurso_id' => 'required',

            'prestacion_id' => 'required',

            'fecha_atencion' => 'required|date',

            'hora_inicio' => 'required'

        ]);

        /*
        |--------------------------------------------------------------------------
        | OBTENER PRESTACION
        |--------------------------------------------------------------------------
        */

        $prestacion = Prestacion::findOrFail(
                            $request->prestacion_id
                        );

        /*
        |--------------------------------------------------------------------------
        | CALCULAR HORA FIN PROGRAMADA
        |--------------------------------------------------------------------------
        */

        $horaInicio = Carbon::parse(
                            $request->hora_inicio
                        );

        $horaFin = $horaInicio->copy()
                    ->addMinutes(
                        $prestacion->duracion_estimada_minutos
                    );

        /*
        |--------------------------------------------------------------------------
        | VALIDAR COLISIONES
        |--------------------------------------------------------------------------
        */

        $colision = Agenda::where(

                        'recurso_id',
                        $request->recurso_id

                    )

                    ->where(
                        'fecha_atencion',
                        $request->fecha_atencion
                    )

                    ->where(function ($query) use (

                        $request,
                        $horaFin

                    ) {

                        $query->whereBetween(

                            'hora_inicio',

                            [

                                $request->hora_inicio,
                                $horaFin->format('H:i:s')

                            ]

                        );

                    })

                    ->exists();

        if ($colision)
        {
            return back()
                    ->withInput()
                    ->with(

                        'error',

                        'Ya existe una agenda registrada en ese horario.'

                    );
        }

        /*
        |--------------------------------------------------------------------------
        | CREAR AGENDA
        |--------------------------------------------------------------------------
        */

        Agenda::create([

            /*
            |--------------------------------------------------------------------------
            | SNAPSHOT PACIENTE
            |--------------------------------------------------------------------------
            */

            'paciente_id' => $request->paciente_id,

            'carnet' => $request->carnet,

            'nombre_completo' => $request->nombre_completo,

            'seguro' => $request->seguro,

            'edad' => $request->edad,

            'sexo' => $request->sexo,

            'his' => $request->his,

            /*
            |--------------------------------------------------------------------------
            | RELACIONES
            |--------------------------------------------------------------------------
            */

            'personal_id' => $request->personal_id,

            'servicio_id' => $request->servicio_id,

            'recurso_id' => $request->recurso_id,

            'prestacion_id' => $request->prestacion_id,

            /*
            |--------------------------------------------------------------------------
            | FECHAS Y HORAS
            |--------------------------------------------------------------------------
            */

            'fecha_atencion' => $request->fecha_atencion,

            'hora_inicio' => $request->hora_inicio,

            'hora_fin_programada' =>
                $horaFin->format('H:i:s'),

            'hora_fin_real' => null,

            /*
            |--------------------------------------------------------------------------
            | ESTADO
            |--------------------------------------------------------------------------
            */

            'estado' => 'PROGRAMADO',

            /*
            |--------------------------------------------------------------------------
            | OBSERVACIONES
            |--------------------------------------------------------------------------
            */

            'detalle' => $request->detalle,

            'observaciones' => $request->observaciones

        ]);

        return redirect()
                ->route('agenda.index')
                ->with(

                    'success',

                    'Agenda registrada correctamente.'

                );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Agenda $agenda)
    {
        $servicios = Servicio::where('estado', 'ACTIVO')
                            ->orderBy('nombre')
                            ->get();

        return view(
            'agenda.edit',
            compact(

                'agenda',
                'servicios'

            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        Agenda $agenda
    )
    {
        $request->validate([

            'estado' => 'required'

        ]);

        $agenda->update([

            'estado' => $request->estado,

            'hora_fin_real' => $request->hora_fin_real,

            'detalle' => $request->detalle,

            'observaciones' => $request->observaciones

        ]);

        return redirect()
                ->route('agenda.index')
                ->with(

                    'success',

                    'Agenda actualizada correctamente.'

                );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Agenda $agenda)
    {
        $agenda->update([

            'estado' => 'CANCELADO'

        ]);

        return redirect()
                ->route('agenda.index')
                ->with(

                    'success',

                    'Agenda cancelada correctamente.'

                );
    }
}
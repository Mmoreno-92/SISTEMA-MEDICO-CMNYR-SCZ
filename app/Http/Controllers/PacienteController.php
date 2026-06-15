<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Paciente;
use App\Models\Seguro;
use App\Models\Personal;

class PacienteController extends Controller
{
    public function index()
    {
        $pacientes = Paciente::latest()->get();

        return view('paciente.index', compact('pacientes'));
    }

    public function create()
    {
        $seguros = Seguro::where('estado', 'VIGENTE')->get();

        $medicos = Personal::where('tipo_personal', 'MEDICO')->get();

        return view('paciente.create', compact(
            'seguros',
            'medicos'
        ));
    }

    public function store(Request $request)
    {
        Paciente::create([

            'carnet' => $request->carnet,
            'extension' => $request->extension,

            'user_id' => auth()->id(),

            'nombre1' => $request->nombre1,
            'nombre2' => $request->nombre2,
            'nombre3' => $request->nombre3,

            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno,

            'casada' => $request->casada,
            'viuda' => $request->viuda,

            'fecha_nacimiento' => $request->fecha_nacimiento,

            'sexo' => $request->sexo,

            'hc' => $request->hc,
            'codigo_his' => $request->codigo_his,

            'departamento' => $request->departamento,
            'localidad' => $request->localidad,
            'zona' => $request->zona,

            'direccion' => $request->direccion,
            'telefono' => $request->telefono,

            'centro_referencia' => $request->centro_referencia,

            'diagnostico_referencia' => $request->diagnostico_referencia,

            'seguro_id' => $request->seguro_id,

            'medico_id' => $request->medico_id,

            'servicio_prestado' => $request->servicio_prestado,

            'estado_actual' => $request->estado_actual,

            'ocupacion' => $request->ocupacion,

        ]);

        return redirect()->route('paciente.index');
    }

    public function edit($id)
{
    $paciente = Paciente::findOrFail($id);

    $seguros = Seguro::where('estado', 'VIGENTE')->get();

    $medicos = Personal::where('tipo_personal', 'MEDICO')->get();

    return view('paciente.edit', compact(
        'paciente',
        'seguros',
        'medicos'
    ));
}

public function update(Request $request, $id)
{
    $paciente = Paciente::findOrFail($id);

    $paciente->update($request->all());

    return redirect()
        ->route('paciente.index')
        ->with('success', 'Paciente actualizado correctamente');
}

public function destroy($id)
{
    $paciente = Paciente::findOrFail($id);

    $paciente->delete();

    return redirect()
        ->route('paciente.index')
        ->with('success', 'Paciente eliminado correctamente');
}



public function validarCarnet($carnet)
{
    $existe = Paciente::where('carnet', $carnet)->exists();

    return response()->json([
        'existe' => $existe
    ]);
}
}
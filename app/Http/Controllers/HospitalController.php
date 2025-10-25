<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HospitalController extends Controller
{
    public function index()
    {
        // Obtenemos la lista de hospitales con el nombre de la clínica relacionada
        $hospitales = Hospital::with('clinica:id_clinica,nombre')
            ->get()
            ->map(function ($hospital) {
                return [
                    'id_hospital' => $hospital->id_hospital,
                    'nombre_clinica' => $hospital->clinica->nombre,
                    'nombre' => $hospital->nombre,
                    'telefono' => $hospital->telefono,
                    'direccion' => $hospital->direccion,
                    'correo' => $hospital->correo,
                    'contrasenia' => $hospital->contrasenia,
                    'responsable' => $hospital->responsable,
                ];
            });

        return response()->json(['hospitales' => $hospitales]);
    }

    public function show($id)
    {
        // Obtenemos el hospital por su ID junto con el nombre de la clínica relacionada
        $hospital = Hospital::with('clinica:id_clinica,nombre')->findOrFail($id);

        $data = [
            'id_hospital' => $hospital->id_hospital,
            'nombre_clinica' => $hospital->clinica->nombre,
            'nombre' => $hospital->nombre,
            'telefono' => $hospital->telefono,
            'direccion' => $hospital->direccion,
            'correo' => $hospital->correo,
            'contrasenia' => $hospital->contrasenia,
            'responsable' => $hospital->responsable,
        ];

        return response()->json($data);
    }

    public function store(Request $request)
    {
        // Validación de datos
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'required|string|max:255',
            'correo' => 'required|email|max:255|unique:hospitales',
            'contrasenia' => 'required|string',
            'responsable' => 'nullable|string|max:255',
        ]);

        // Respuesta en caso de que la validación falle
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Creación del hospital con id_clinica por defecto
        $hospital = Hospital::create([
            'id_clinica' => $request->input('id_clinica', 1), // Valor por defecto de 1
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'correo' => $request->correo,
            'contrasenia' => $request->contrasenia, // Encriptación de la contraseña
            'responsable' => $request->responsable,
        ]);

        return response()->json($hospital, 201);
    }

    public function update(Request $request, $id)
    {
        $hospital = Hospital::findOrFail($id);
        $hospital->update($request->all());
        return response()->json($hospital, 200);
    }

    public function destroy($id)
    {
        Hospital::destroy($id);
        return response()->json(null, 204);
    }
}

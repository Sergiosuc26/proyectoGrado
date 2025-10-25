<?php

namespace App\Http\Controllers;

use App\Models\Clinica;
use Illuminate\Http\Request;

class ClinicaController extends Controller
{
    public function index()
    {
        return Clinica::all();
    }

    public function show($id)
    {
        return Clinica::findOrFail($id);
    }

    public function store(Request $request)
    {
        $clinica = Clinica::create($request->all());
        return response()->json($clinica, 201);
    }

    public function update(Request $request, $id)
    {
        $clinica = Clinica::findOrFail($id);
        $clinica->update($request->all());
        return response()->json($clinica, 200);
    }

    public function destroy($id)
    {
        Clinica::destroy($id);
        return response()->json(null, 204);
    }
}

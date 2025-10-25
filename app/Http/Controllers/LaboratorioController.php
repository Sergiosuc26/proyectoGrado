<?php

namespace App\Http\Controllers;

use App\Models\Laboratorio;
use Illuminate\Http\Request;

class LaboratorioController extends Controller
{
    public function index()
    {
        return Laboratorio::all();
    }

    public function show($id)
    {
        return Laboratorio::findOrFail($id);
    }

    public function store(Request $request)
    {
        $laboratorio = Laboratorio::create($request->all());
        return response()->json($laboratorio, 201);
    }

    public function update(Request $request, $id)
    {
        $laboratorio = Laboratorio::findOrFail($id);
        $laboratorio->update($request->all());
        return response()->json($laboratorio, 200);
    }

    public function destroy($id)
    {
        Laboratorio::destroy($id);
        return response()->json(null, 204);
    }
}

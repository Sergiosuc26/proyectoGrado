<?php

namespace App\Http\Controllers;

use App\Models\Encargado;
use Illuminate\Http\Request;

class EncargadoController extends Controller
{
    public function index()
    {
        return Encargado::all();
    }

    public function show($ci)
    {
        return Encargado::findOrFail($ci);
    }

    public function store(Request $request)
    {
        $encargado = Encargado::create($request->all());
        return response()->json($encargado, 201);
    }

    public function update(Request $request, $ci)
    {
        $encargado = Encargado::findOrFail($ci);
        $encargado->update($request->all());
        return response()->json($encargado, 200);
    }

    public function destroy($ci)
    {
        Encargado::destroy($ci);
        return response()->json(null, 204);
    }
}

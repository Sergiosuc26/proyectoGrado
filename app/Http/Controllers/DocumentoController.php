<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Http\Request;

class DocumentoController extends Controller
{
    public function index()
    {
        return Documento::all();
    }

    public function show($id)
    {
        return Documento::findOrFail($id);
    }

    public function store(Request $request)
    {
        $documento = Documento::create($request->all());
        return response()->json($documento, 201);
    }

    public function update(Request $request, $id)
    {
        $documento = Documento::findOrFail($id);
        $documento->update($request->all());
        return response()->json($documento, 200);
    }

    public function destroy($id)
    {
        Documento::destroy($id);
        return response()->json(null, 204);
    }
}

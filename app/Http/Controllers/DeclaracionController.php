<?php

namespace App\Http\Controllers;

use App\Models\Declaracion;
use Illuminate\Http\Request;

class DeclaracionController extends Controller
{
    public function create()
    {
        return view('declaracion.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_contribuyente' => 'required',
            'direccion_establecimiento' => 'required',
            'nit_dui' => 'required',
            'nrc' => 'required',
            'anio' => 'required|digits:4',
            'monto_activo' => 'required|numeric',
            'correo' => 'required|email',
            'archivo_pdf' => 'required|mimes:pdf|max:2048',
        ]);

        $path = $request->file('archivo_pdf')->store('declaraciones', 'public');

        Declaracion::create([
            'nombre_contribuyente' => $request->nombre_contribuyente,
            'direccion_establecimiento' => $request->direccion_establecimiento,
            'nit_dui' => $request->nit_dui,
            'nrc' => $request->nrc,
            'anio' => $request->anio,
            'monto_activo' => $request->monto_activo,
            'correo' => $request->correo,
            'archivo_pdf' => $path,
        ]);

        return back()->with('success', 'Declaración enviada correctamente');
    }
}


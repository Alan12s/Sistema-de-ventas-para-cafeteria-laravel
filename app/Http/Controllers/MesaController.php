<?php

namespace App\Http\Controllers;

use App\Models\Mesa;       // 👈 IMPORTAR Mesa
use App\Models\Producto;   // 👈 IMPORTAR Producto
use App\Models\VentaDetalle;
use Illuminate\Http\Request;


class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::all();
        return view('mesas.index', compact('mesas'));
    }

    public function create()
    {
        return view('mesas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
        ]);

        Mesa::create([
            'nombre' => $request->nombre,
            'activa' => true,
        ]);

        return redirect()->route('mesas.index')->with('success', 'Mesa creada correctamente.');
    }

    public function edit(Mesa $mesa)
    {
        return view('mesas.edit', compact('mesa'));
    }

    public function update(Request $request, Mesa $mesa)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'activa' => 'required|boolean',
        ]);

        $mesa->update($request->all());

        return redirect()->route('mesas.index')->with('success', 'Mesa actualizada correctamente.');
    }

    public function destroy(Mesa $mesa)
    {
        $mesa->delete();
        return redirect()->route('mesas.index')->with('success', 'Mesa eliminada correctamente.');
    }
}

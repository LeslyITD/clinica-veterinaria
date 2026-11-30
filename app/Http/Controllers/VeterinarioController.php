<?php

namespace App\Http\Controllers;

use App\Models\Veterinario;
use Illuminate\Http\Request;

class VeterinarioController extends Controller
{
    /**
     * Muestra el formulario de registro y el listado de médicos veterinarios.
     */
    public function index()
    {
        $veterinarios = Veterinario::latest()->get();
        return view('administrador.veterinarios', compact('veterinarios'));
    }

    /**
     * Valida y registra un nuevo veterinario en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'especialidad' => 'required|string|max:100',
            'telefono' => 'required|string|max:20',
            'email' => 'required|email|unique:veterinarios,email',
        ]);

        Veterinario::create($request->all());

        return redirect()->route('veterinarios.index')->with('success', 'Veterinario registrado correctamente.');
    }

    /**
     * Elimina un veterinario del sistema.
     */
    public function destroy(Veterinario $veterinario)
    {
        $veterinario->delete();
        return redirect()->route('veterinarios.index')->with('success', 'Veterinario eliminado del registro.');
    }
}
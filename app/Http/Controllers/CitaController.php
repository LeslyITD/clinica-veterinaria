<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Mascota;
use App\Models\Veterinario;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    //muestra el formulario para agendar citas y el listado general.
    public function index()
    {
        $citas = Cita::with(['mascota.propietario', 'veterinario'])->latest('fecha_hora')->get();
        $mascotas = Mascota::with('propietario')->get();
        $veterinarios = Veterinario::all();
        return view('administrador.citas', compact('citas', 'mascotas', 'veterinarios'));
    }

    //valida o agenda una nueva cita médica en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'veterinario_id' => 'required|exists:veterinarios,id',
            'fecha_hora' => 'required|date',
            'motivo' => 'required|string|max:255',
        ]);

        Cita::create($request->all());

        return redirect()->route('citas.index')->with('success', 'Cita médica agendada correctamente.');
    }

    //cmbia el estado de la cita como de pendiente a atendida
    public function completar(Cita $cita)
    {
        $cita->update(['estado' => 'Atendida']);
        return redirect()->route('citas.index')->with('success', 'Cita marcada como atendida.');
    }

    //cancela o elimina cita medica 
    public function destroy(Cita $cita)
    {
        $cita->delete();
        return redirect()->route('citas.index')->with('success', 'Cita cancelada correctamente.');
    }
}
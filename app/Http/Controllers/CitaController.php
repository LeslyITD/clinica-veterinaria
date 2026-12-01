<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Mascota;
use App\Models\Veterinario;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        $citas = Cita::with(['mascota.propietario', 'veterinario'])
            ->orderBy('fecha_hora', 'desc')
            ->get();
        $mascotas = Mascota::with('propietario')->get();
        $veterinarios = Veterinario::all();

        return view('administrador.citas', compact('citas', 'mascotas', 'veterinarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mascota_id'     => 'required|exists:mascotas,id',
            'veterinario_id' => 'required|exists:veterinarios,id',
            'fecha_hora'     => 'required|date',
            'motivo'         => 'required|string|max:255',
        ], [
            'mascota_id.required'     => 'Seleccione una mascota.',
            'veterinario_id.required' => 'Seleccione un veterinario.',
            'fecha_hora.required'     => 'Ingrese la fecha y hora de la cita.',
            'motivo.required'         => 'Ingrese el motivo de la consulta.',
        ]);

        Cita::create([
            'mascota_id'     => $request->mascota_id,
            'veterinario_id' => $request->veterinario_id,
            'fecha_hora'     => $request->fecha_hora,
            'motivo'         => $request->motivo,
            'estado'         => 'Pendiente',
        ]);

        return back()->with('success', 'Cita médica agendada correctamente.');
    }

    public function completar(Cita $cita)
    {
        $cita->update(['estado' => 'Atendida']);

        return back()->with('success', 'La cita ha sido marcada como Atendida.');
    }

    public function atender(Request $request, Cita $cita)
    {
        $request->validate([
            'diagnostico' => 'required|string|min:5|max:1000',
        ], [
            'diagnostico.required' => 'Debe ingresar el diagnóstico o tratamiento aplicado.',
            'diagnostico.min'      => 'El diagnóstico debe tener al menos 5 caracteres.',
        ]);

        $cita->update([
            'diagnostico' => $request->diagnostico,
            'estado'      => 'Atendida',
        ]);

        return back()->with('success', 'Consulta médica registrada y cita marcada como Atendida.');
    }

    public function destroy(Cita $cita)
    {
        $cita->delete();

        return back()->with('success', 'Cita cancelada y eliminada del sistema.');
    }
}
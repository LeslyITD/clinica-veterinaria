<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mascota;
use App\Models\Propietario;

class MascotaController extends Controller
{
    //muestra el formulario de registro y el listado de mascotas con su propietario.
    public function index(){
        $mascotas = Mascota::with('propietario')->latest()->get();
        $propietarios = Propietario::all();
        return view('administrador.mascotas', compact('mascotas', 'propietarios'));
    }

    //valida y guarda una nueva mascota en la base de datos

    public function store(Request $request) {
        $request->validate([
            'propietario_id' => 'required|exists:propietarios,id',
            'nombre' => 'required|string|max:100',
            'especie' => 'required|string|max:50',
            'raza' => 'nullable|string|max:100',
            'edad' => 'nullable|integer|min:0|max:50',
        ]);

        Mascota::create($request->all());

        return redirect()->route('mascotas.index')->with('sucess', 'Mascota registrada correctamente');
    }

    // elimina una mascota registrada

    public function destroy(Mascota $mascota) {
        $mascota->delete();
        return redirect()->route('mascotas.index')->with('sucess', 'Mascota eliminada del sistema. ');
    }
}

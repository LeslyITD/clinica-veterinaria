@extends('layouts.app')

@section('title', 'Gestión de Mascotas - VetCare')

@section('content')
<div class="header">
    <h2>🐾 Gestión de Pacientes (Mascotas)</h2>
    <a href="{{ url('/administrador') }}" class="btn-secondary">← Volver al Panel</a>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert-error">
        <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card" style="margin-bottom: 24px;">
    <h3>Registrar Nueva Mascota</h3>
    <form action="{{ route('mascotas.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div class="input-group">
                <label for="propietario_id">Propietario *</label>
                <select name="propietario_id" id="propietario_id" required>
                    <option value="">-- Selecciona un dueño --</option>
                    @foreach($propietarios as $prop)
                        <option value="{{ $prop->id }}">{{ $prop->nombre }} ({{ $prop->dni }})</option>
                    @endforeach
                </select>
            </div>

            <div class="input-group">
                <label for="nombre">Nombre de la Mascota *</label>
                <input type="text" name="nombre" id="nombre" placeholder="Ej. Max" required>
            </div>

            <div class="input-group">
                <label for="especie">Especie *</label>
                <select name="especie" id="especie" required>
                    <option value="Perro">Perro</option>
                    <option value="Gato">Gato</option>
                    <option value="Ave">Ave</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="input-group">
                <label for="raza">Raza</label>
                <input type="text" name="raza" id="raza" placeholder="Ej. Labrador">
            </div>

            <div class="input-group">
                <label for="edad">Edad (años)</label>
                <input type="number" name="edad" id="edad" min="0" max="50" placeholder="Ej. 3">
            </div>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 10px;">Guardar Mascota</button>
    </form>
</div>

<div class="card">
    <h3>Mascotas Registradas ({{ $mascotas->count() }})</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Especie / Raza</th>
                <th>Edad</th>
                <th>Propietario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mascotas as $mascota)
                <tr>
                    <td>{{ $mascota->id }}</td>
                    <td><strong>{{ $mascota->nombre }}</strong></td>
                    <td>{{ $mascota->especie }} {{ $mascota->raza ? '- ' . $mascota->raza : '' }}</td>
                    <td>{{ $mascota->edad !== null ? $mascota->edad . ' años' : 'N/A' }}</td>
                    <td>{{ $mascota->propietario->nombre ?? 'Sin asignar' }}</td>
                    <td>
                        <form action="{{ route('mascotas.destroy', $mascota) }}" method="POST" onsubmit="return confirm('¿Eliminar esta mascota?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" style="padding: 6px 12px; font-size: 12px;">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #777;">Aún no hay mascotas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
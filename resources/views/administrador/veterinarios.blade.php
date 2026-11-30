@extends('layouts.app')

@section('title', 'Gestión de Veterinarios - VetCare')

@section('content')
<div class="header">
    <h2>🩺 Equipo Médico Veterinario</h2>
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
    <h3>Registrar Nuevo Veterinario</h3>
    <form action="{{ route('veterinarios.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
            <div class="input-group">
                <label for="nombre">Nombre Completo *</label>
                <input type="text" name="nombre" id="nombre" placeholder="Ej. Dr. Carlos Mendoza" required>
            </div>

            <div class="input-group">
                <label for="especialidad">Especialidad *</label>
                <select name="especialidad" id="especialidad" required>
                    <option value="Medicina General">Medicina General</option>
                    <option value="Cirugía Veterinaria">Cirugía Veterinaria</option>
                    <option value="Dermatología">Dermatología</option>
                    <option value="Animales Exóticos">Animales Exóticos</option>
                </select>
            </div>

            <div class="input-group">
                <label for="telefono">Teléfono *</label>
                <input type="text" name="telefono" id="telefono" placeholder="Ej. 987654321" required>
            </div>

            <div class="input-group">
                <label for="email">Correo Electrónico *</label>
                <input type="email" name="email" id="email" placeholder="doctor@vetcare.com" required>
            </div>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 10px;">Guardar Veterinario</button>
    </form>
</div>

<div class="card">
    <h3>Veterinarios Registrados ({{ $veterinarios->count() }})</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Especialidad</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($veterinarios as $vet)
                <tr>
                    <td>{{ $vet->id }}</td>
                    <td><strong>{{ $vet->nombre }}</strong></td>
                    <td>{{ $vet->especialidad }}</td>
                    <td>{{ $vet->telefono }}</td>
                    <td>{{ $vet->email }}</td>
                    <td>
                        <form action="{{ route('veterinarios.destroy', $vet) }}" method="POST" onsubmit="return confirm('¿Eliminar este veterinario?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" style="padding: 6px 12px; font-size: 12px;">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #777;">Aún no hay veterinarios registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
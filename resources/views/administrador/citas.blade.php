@extends('layouts.app')

@section('title', 'Gestión de Citas Médicas - VetCare')

@section('content')
<div class="header">
    <h2>📅 Agenda de Citas Médicas</h2>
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
    <h3>Agendar Nueva Cita</h3>
    <form action="{{ route('citas.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
            <div class="input-group">
                <label for="mascota_id">Paciente (Mascota) *</label>
                <select name="mascota_id" id="mascota_id" required>
                    <option value="">-- Selecciona una mascota --</option>
                    @foreach($mascotas as $mascota)
                        <option value="{{ $mascota->id }}">
                            {{ $mascota->nombre }} ({{ $mascota->especie }}) - Dueño: {{ $mascota->propietario->nombre ?? 'N/A' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="input-group">
                <label for="veterinario_id">Médico Veterinario *</label>
                <select name="veterinario_id" id="veterinario_id" required>
                    <option value="">-- Selecciona un doctor --</option>
                    @foreach($veterinarios as $vet)
                        <option value="{{ $vet->id }}">{{ $vet->nombre }} ({{ $vet->especialidad }})</option>
                    @endforeach
                </select>
            </div>

            <div class="input-group">
                <label for="fecha_hora">Fecha y Hora *</label>
                <input type="datetime-local" name="fecha_hora" id="fecha_hora" required>
            </div>

            <div class="input-group">
                <label for="motivo">Motivo de Consulta *</label>
                <input type="text" name="motivo" id="motivo" placeholder="Ej. Vacunación anual / Control" required>
            </div>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 10px;">Agendar Cita</button>
    </form>
</div>

<div class="card">
    <h3>Citas Programadas ({{ $citas->count() }})</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha y Hora</th>
                <th>Paciente</th>
                <th>Veterinario</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($citas as $cita)
                <tr>
                    <td>{{ $cita->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($cita->fecha_hora)->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $cita->mascota->nombre ?? 'N/A' }}</strong></td>
                    <td>{{ $cita->veterinario->nombre ?? 'N/A' }}</td>
                    <td>{{ $cita->motivo }}</td>
                    <td>
                        <span style="padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; background: {{ $cita->estado == 'Atendida' ? '#d4edda' : '#fff3cd' }}; color: {{ $cita->estado == 'Atendida' ? '#155724' : '#856404' }};">
                            {{ $cita->estado }}
                        </span>
                    </td>
                    <td style="display: flex; gap: 6px;">
                        @if($cita->estado == 'Pendiente')
                            <form action="{{ route('citas.completar', $cita) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-primary" style="padding: 6px 10px; font-size: 12px;">Atender</button>
                            </form>
                        @endif
                        <form action="{{ route('citas.destroy', $cita) }}" method="POST" onsubmit="return confirm('¿Cancelar esta cita?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" style="padding: 6px 10px; font-size: 12px;">Cancelar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #777;">No hay citas médicas programadas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
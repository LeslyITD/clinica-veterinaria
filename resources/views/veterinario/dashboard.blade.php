@extends('layouts.app')

@section('content')
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="color:#7A1C3D; margin:0;">Panel Médico Veterinario - Agenda y Atención</h2>
        <a href="{{ route('logout') }}" style="background:#6c757d; color:#fff; padding:8px 14px; border-radius:6px; text-decoration:none;">Cerrar Sesión</a>
    </div>

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:6px; margin-bottom:15px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
        <h3 style="color:#00A896; margin-top:0;">Citas Programadas e Historial de Atención</h3>
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#7A1C3D; color:#fff; text-align:left;">
                    <th style="padding:10px;">Fecha / Hora</th>
                    <th style="padding:10px;">Paciente (Dueño)</th>
                    <th style="padding:10px;">Veterinario</th>
                    <th style="padding:10px;">Motivo</th>
                    <th style="padding:10px;">Estado</th>
                    <th style="padding:10px;">Diagnóstico / Atención</th>
                </tr>
            </thead>
            <tbody>
                @foreach($citas as $cita)
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:10px;">{{ $cita->fecha_hora }}</td>
                    <td style="padding:10px;"><strong>{{ $cita->mascota->nombre }}</strong> ({{ $cita->mascota->propietario->nombre }})</td>
                    <td style="padding:10px;">{{ $cita->veterinario->nombre }}</td>
                    <td style="padding:10px;">{{ $cita->motivo }}</td>
                    <td style="padding:10px;">
                        <span style="padding:4px 10px; border-radius:12px; font-size:12px; color:#fff; background:{{ $cita->estado == 'Atendida' ? '#00A896' : '#e0a800' }};">
                            {{ $cita->estado }}
                        </span>
                    </td>
                    <td style="padding:10px;">
                        @if($cita->estado == 'Pendiente')
                            <form action="{{ route('citas.atender', $cita->id) }}" method="POST" style="display:flex; gap:6px;">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="diagnostico" placeholder="Ingrese diagnóstico y tratamiento..." required style="padding:6px; border:1px solid #ccc; border-radius:4px; width:220px;">
                                <button type="submit" style="background:#00A896; color:#fff; border:none; padding:6px 12px; border-radius:4px; cursor:pointer;">Registrar</button>
                            </form>
                        @else
                            <span style="color:#333;">{{ $cita->diagnostico ?? 'Atendida sin observaciones' }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
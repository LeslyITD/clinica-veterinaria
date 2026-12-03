@extends('layouts.app')

@section('content')
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="color:#7A1C3D; margin:0;">Portal del Propietario - Mis Mascotas e Historial</h2>
        <a href="{{ route('logout') }}" style="background:#6c757d; color:#fff; padding:8px 14px; border-radius:6px; text-decoration:none;">Cerrar Sesión</a>
    </div>

    <div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.08); margin-bottom:25px;">
        <h3 style="color:#00A896; margin-top:0;">Pacientes Registrados</h3>
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#7A1C3D; color:#fff; text-align:left;">
                    <th style="padding:10px;">Mascota</th>
                    <th style="padding:10px;">Especie / Raza</th>
                    <th style="padding:10px;">Edad</th>
                    <th style="padding:10px;">Propietario</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mascotas as $mascota)
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:10px;"><strong>{{ $mascota->nombre }}</strong></td>
                    <td style="padding:10px;">{{ $mascota->especie }} - {{ $mascota->raza }}</td>
                    <td style="padding:10px;">{{ $mascota->edad }} años</td>
                    <td style="padding:10px;">{{ $mascota->propietario->nombre }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
        <h3 style="color:#00A896; margin-top:0;">Historial Clínico y Próximas Citas</h3>
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#7A1C3D; color:#fff; text-align:left;">
                    <th style="padding:10px;">Fecha</th>
                    <th style="padding:10px;">Mascota</th>
                    <th style="padding:10px;">Veterinario</th>
                    <th style="padding:10px;">Motivo</th>
                    <th style="padding:10px;">Diagnóstico Médico</th>
                    <th style="padding:10px;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($citas as $cita)
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:10px;">{{ $cita->fecha_hora }}</td>
                    <td style="padding:10px;"><strong>{{ $cita->mascota->nombre }}</strong></td>
                    <td style="padding:10px;">{{ $cita->veterinario->nombre }}</td>
                    <td style="padding:10px;">{{ $cita->motivo }}</td>
                    <td style="padding:10px;">{{ $cita->diagnostico ?? 'Pendiente de evaluación' }}</td>
                    <td style="padding:10px;">
                        <span style="padding:4px 10px; border-radius:12px; font-size:12px; color:#fff; background:{{ $cita->estado == 'Atendida' ? '#00A896' : '#e0a800' }};">
                            {{ $cita->estado }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
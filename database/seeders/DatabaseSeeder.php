<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Propietario;
use App\Models\Mascota;
use App\Models\Veterinario;
use App\Models\Cita;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $prop1 = Propietario::create([
            'nombre' => 'Ana Torres Gómez',
            'telefono' => '987654321',
            'email' => 'ana.torres@email.com',
        ]);

        $prop2 = Propietario::create([
            'nombre' => 'Luis Paredes Ríos',
            'telefono' => '912345678',
            'email' => 'luis.paredes@email.com',
        ]); 

        $mascota1 = Mascota::create([
            'propietario_id' => $prop1->id,
            'nombre' => 'Max',
            'especie' => 'Perro',
            'raza' => 'Labrador',
            'edad' => 3,
        ]);

        $mascota2 = Mascota::create([
            'propietario_id' => $prop2->id,
            'nombre' => 'Michi',
            'especie' => 'Gato',
            'raza' => 'Siamés',
            'edad' => 2,
        ]);

        $vet1 = Veterinario::create([
            'nombre' => 'Dr. Carlos Mendoza',
            'especialidad' => 'Medicina General',
            'telefono' => '999888777',
            'email' => 'cmendoza@vetcare.com',
        ]);

        $vet2 = Veterinario::create([
            'nombre' => 'Dra. Sofía Rojas',
            'especialidad' => 'Cirugía Veterinaria',
            'telefono' => '966555444',
            'email' => 'srojas@vetcare.com',
        ]);

        Cita::create([
            'mascota_id' => $mascota1->id,
            'veterinario_id' => $vet1->id,
            'fecha_hora' => '2026-12-01 10:00:00',
            'motivo' => 'Vacunación anual y desparasitación',
            'estado' => 'Pendiente',
        ]);

        Cita::create([
            'mascota_id' => $mascota2->id,
            'veterinario_id' => $vet2->id,
            'fecha_hora' => '2026-11-30 16:30:00',
            'motivo' => 'Control postoperatorio',
            'estado' => 'Atendida',
        ]);
    }
}
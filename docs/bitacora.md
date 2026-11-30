# Bitácora de Desarrollo - Hito 3

| Fecha | Rama Git | Actividad Realizada | Entregable / Commit |
| :--- | :--- | :--- | :--- |
| Hito 2 | `main` | Configuración inicial de Laravel, diseño de login por roles, plantilla maestra `app.blade.php` y módulo base de Propietarios. | Base estructural del proyecto |
| 30/11/2026 | `feature/modulo-mascotas` | Creación de migración `mascotas` con llave foránea `propietario_id`, modelo Eloquent, `MascotaController` y vista Blade. | PR #1 fusionado a `main` |
| 30/11/2026 | `feature/modulo-veterinarios` | Creación de migración `veterinarios`, modelo, controlador y vista de gestión del equipo médico veterinario. | PR #2 fusionado a `main` |
| 30/11/2026 | `feature/modulo-citas` | Implementación de tabla `citas` con doble relación foránea, agendamiento, cambio de estado a *Atendida* y cancelación. | PR #3 fusionado a `main` |
| 30/11/2026 | `docs/evidencias-y-seeder` | Configuración de BD `clinica_veterinaria`, creación de `DatabaseSeeder`, exportación de `database/script.sql` y documentación. | PR #4 fusionado a `main` |
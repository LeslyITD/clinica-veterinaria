# Matriz de Pruebas Funcionales - Hito 3

| ID | Módulo | Caso de Prueba | Datos de Entrada | Resultado Esperado | Estado |
| :---: | :--- | :--- | :--- | :--- | :---: |
| CP-01 | Login | Acceso por rol Administrador | Selección de rol `Administrador` | Redirección exitosa a `/administrador` | Aprobado |
| CP-02 | Propietarios | Registro de nuevo propietario | Nombre: *Ana Torres*, Tel: *987654321*, Email: *ana.torres@email.com* | Registro guardado en MySQL y mensaje de confirmación | Aprobado |
| CP-03 | Mascotas | Registro de mascota vinculada a dueño | Propietario: *Ana Torres*, Nombre: *Max*, Especie: *Perro*, Edad: *3* | Mascota aparece en la tabla mostrando el nombre de su propietario | Aprobado |
| CP-04 | Veterinarios | Registro de médico veterinario | Nombre: *Dr. Carlos Mendoza*, Esp: *Medicina General*, Email único | Veterinario registrado y listado con contador actualizado | Aprobado |
| CP-05 | Citas Médicas | Agendamiento de consulta | Mascota: *Max*, Vet: *Dr. Carlos Mendoza*, Fecha futura, Motivo | Cita creada con estado inicial *Pendiente* | Aprobado |
| CP-06 | Citas Médicas | Actualización de estado de cita | Clic en botón **Atender** sobre cita *Pendiente* | Estado cambia dinámicamente a *Atendida* (etiqueta verde) | Aprobado |
| CP-07 | Base de Datos | Poblamiento automático | Ejecución de `php artisan migrate:fresh --seed` | Creación de tablas e inserción de registros iniciales sin errores | Aprobado |
# Plan de Trabajo hacia el Hito 4 (25% Restante)

Para completar el 100% del sistema en la entrega final (Hito 4), se ejecutarán las siguientes tareas:

1. **Módulo de Historial Clínico (`feature/historial-clinico`):**
   * Crear tabla `historiales_clinicos` vinculada a `cita_id` y `mascota_id`.
   * Permitir al rol Veterinario registrar diagnóstico, tratamiento aplicado, peso y observaciones al atender una cita.
2. **Vistas Específicas para Roles Veterinario y Propietario (`feature/paneles-rol`):**
   * Habilitar en `/veterinario` la agenda filtrada de citas del día.
   * Habilitar en `/propietario` la consulta de sus mascotas registradas y sus próximas citas.
3. **Generación de Comprobante / Receta Médica:**
   * Implementar vista imprimible o exportación PDF del resumen de atención médica.
4. **Pulido Final y Despliegue:**
   * Actualizar `README.md` con guía de instalación paso a paso y capturas de pantalla finales.
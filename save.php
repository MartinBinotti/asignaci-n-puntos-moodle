<?php
require_once('../../config.php');

// Obtener parámetros enviados desde el formulario.
$courseid = required_param('courseid', PARAM_INT);
$userid = required_param('userid', PARAM_INT);
$puntaje = required_param('puntaje', PARAM_FLOAT); // Ahora usamos FLOAT para compatibilidad con `scoreTeacher`.

// Configuración de contexto.
$context = context_course::instance($courseid);
require_login($courseid);

if (!has_capability('block/asignar_puntaje:assign', $context)) {
    print_error('no_permission', 'block_asignar_puntaje');
}

// Verificar que el usuario esté matriculado en el curso.
$users = get_enrolled_users($context, '', 0, 'u.id');
$valid_user = array_filter($users, function ($user) use ($userid) {
    return $user->id == $userid;
});

if (empty($valid_user)) {
    print_error('invalid_user', 'block_asignar_puntaje');
}

// Actualizar el puntaje en la tabla mdl_video.
global $DB;

try {
    // Verificar si ya existe un registro en la tabla `mdl_video` para este usuario.
    $record = $DB->get_record('video', ['userID' => $userid]);

    if ($record) {
        // Sumar el nuevo puntaje al existente.
        $record->scoreTeacher += $puntaje;

        // Actualizar el registro.
        $DB->update_record('video', $record);
    } else {
        // Si no existe un registro, crear uno nuevo.
        $newrecord = new stdClass();
        $newrecord->userID = $userid;
        $newrecord->scoreTeacher = $puntaje;

        // Insertar el nuevo registro.
        $DB->insert_record('video', $newrecord);
    }

    // Redirigir con mensaje de éxito.
    redirect(new moodle_url('/blocks/asignar_puntaje/form.php', ['courseid' => $courseid]), 
        get_string('puntaje_actualizado', 'block_asignar_puntaje'));
} catch (dml_exception $e) {
    print_error('database_error', 'block_asignar_puntaje', '', $e->getMessage());
}

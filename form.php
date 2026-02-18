<?php
require_once('../../config.php');
require_login();

// Incluir Select2 para un mejor manejo de listas.
$PAGE->requires->js(new moodle_url('https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js'));
$PAGE->requires->css(new moodle_url('https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css'));

// Verificar que el parámetro courseid esté presente y sea válido.
$courseid = required_param('courseid', PARAM_INT);

// Configuración de la página.
$context = context_course::instance($courseid);
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/blocks/asignar_puntaje/form.php', ['courseid' => $courseid]));
$PAGE->set_title(get_string('asignar', 'block_asignar_puntaje'));
$PAGE->set_heading(get_string('asignar', 'block_asignar_puntaje'));

// Verificar permisos.
if (!has_capability('block/asignar_puntaje:assign', $context)) {
    print_error('no_permission', 'block_asignar_puntaje');
}

// Obtener lista de usuarios matriculados en el curso.
$users = get_enrolled_users($context, '', 0, 'u.id, u.firstname, u.lastname');

// Mostrar la cabecera de la página.
echo $OUTPUT->header();
echo html_writer::tag('h2', get_string('asignar', 'block_asignar_puntaje'));

// Verificar que haya usuarios matriculados.
if (empty($users)) {
    echo html_writer::tag('p', get_string('no_users', 'block_asignar_puntaje'));
    echo $OUTPUT->footer();
    exit;
}

// Formulario para asignar puntajes.
echo '<form method="post" action="save.php">';
echo '<input type="hidden" name="courseid" value="' . $courseid . '">';
echo '<label for="userid">Seleccionar Usuario:</label>';
echo '<select name="userid" id="userid" class="user-select" style="width: 100%;">';

// Generar opciones para cada usuario matriculado.
foreach ($users as $user) {
    echo '<option value="' . $user->id . '">' . fullname($user) . '</option>';
}

echo '</select><br><br>';
echo '<label for="puntaje">Puntaje:</label>';
echo '<input type="number" id="puntaje" name="puntaje" min="0" step="0.1" required><br><br>'; // Float compatible.
echo '<input type="submit" value="Asignar">';
echo '</form>';

// Inicializar Select2.
echo '<script>
    require(["jquery"], function($) {
        $(".user-select").select2({
            placeholder: "Selecciona un usuario",
            allowClear: true
        });
    });
</script>';

echo $OUTPUT->footer();

<?php 

class block_asignar_puntaje extends block_base {
    public function init() {
        $this->title = get_string('pluginname', 'block_asignar_puntaje');
    }

    public function get_content() {
        global $COURSE, $USER;

        if ($this->content !== null) {
            return $this->content;
        }

        // Verifica si el usuario tiene la capacidad de asignar puntajes
        if (!has_capability('block/asignar_puntaje:assign', context_course::instance($COURSE->id), $USER->id)) {
            return null; // Evita que el bloque se muestre
        }

        // Crear URL al formulario, incluyendo el parámetro courseid.
        $url = new moodle_url('/blocks/asignar_puntaje/form.php', ['courseid' => $COURSE->id]);

        $this->content = new stdClass();
        $this->content->text = html_writer::link($url, get_string('asignar', 'block_asignar_puntaje'));
        $this->content->footer = ''; // Opcional, para contenido en el pie del bloque.

        return $this->content;
    }

    public function applicable_formats() {
        return ['course-view' => true, 'site' => false]; // Solo en cursos, no en la portada
    }
}

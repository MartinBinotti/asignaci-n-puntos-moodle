<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = array(
    'block/asignar_puntaje:assign' => array(
        'captype' => 'write',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => array(
            'manager' => CAP_ALLOW,
            'teacher' => CAP_ALLOW,
        ),
    ),
);

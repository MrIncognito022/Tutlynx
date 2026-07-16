<?php
/** TutorConnect functions. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$tutorconnect_includes = array( 'theme-setup', 'enqueue', 'helpers', 'customizer', 'seo', 'registration', 'site-installer' );
foreach ( $tutorconnect_includes as $tutorconnect_file ) {
	require_once get_template_directory() . '/inc/' . $tutorconnect_file . '.php';
}

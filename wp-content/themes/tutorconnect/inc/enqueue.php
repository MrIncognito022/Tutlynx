<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function tutorconnect_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'tutorconnect-style', get_template_directory_uri() . '/assets/css/main.css', array(), $version );
	wp_enqueue_style( 'tutorconnect-responsive', get_template_directory_uri() . '/assets/css/responsive.css', array( 'tutorconnect-style' ), $version );
	wp_enqueue_style( 'tutorconnect-customizer', get_template_directory_uri() . '/assets/css/customizer.css', array( 'tutorconnect-responsive' ), $version );
	wp_enqueue_style( 'tutorconnect-premium', get_template_directory_uri() . '/assets/css/premium.css', array( 'tutorconnect-customizer' ), $version );
	wp_enqueue_style( 'tutorconnect-showcase', get_template_directory_uri() . '/assets/css/showcase.css', array( 'tutorconnect-premium' ), $version );
	wp_enqueue_script( 'tutorconnect-main', get_template_directory_uri() . '/assets/js/main.js', array(), $version, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'tutorconnect_enqueue_assets' );

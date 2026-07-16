<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function tutorconnect_mod( $key, $default = '' ) { return get_theme_mod( 'tutorconnect_' . $key, $default ); }
function tutorconnect_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $slug, '/' ) . '/' );
}
function tutorconnect_icon( $name ) {
	$icons = array(
		'check' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg>',
		'arrow' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>',
		'whatsapp' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.5-4A8 8 0 1 1 20 11.5Z"/><path d="M9 8c.4 3 2 4.6 5 5"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}
function tutorconnect_posts_navigation() { the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Previous', 'tutorconnect' ), 'next_text' => __( 'Next', 'tutorconnect' ) ) ); }


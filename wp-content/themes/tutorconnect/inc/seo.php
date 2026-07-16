<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function tutorconnect_breadcrumbs() {
	if ( is_front_page() ) { return; }
	echo '<nav class="breadcrumbs container" aria-label="' . esc_attr__( 'Breadcrumbs', 'tutorconnect' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'tutorconnect' ) . '</a><span aria-hidden="true">/</span>';
	if ( is_singular() ) { echo '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>'; }
	elseif ( is_search() ) { echo '<span aria-current="page">' . esc_html__( 'Search results', 'tutorconnect' ) . '</span>'; }
	else { echo '<span aria-current="page">' . esc_html( get_the_archive_title() ) . '</span>'; }
	echo '</nav>';
}


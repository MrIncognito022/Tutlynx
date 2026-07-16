<?php
/** One-upload site setup and theme-owned subject fallback. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Keep Subjects available when the optional content plugin is not installed.
 */
function tutorconnect_register_subject_post_type() {
	if ( post_type_exists( 'subject' ) ) { return; }
	$labels = array(
		'name'          => __( 'Subjects', 'tutorconnect' ),
		'singular_name' => __( 'Subject', 'tutorconnect' ),
		'add_new_item'  => __( 'Add New Subject', 'tutorconnect' ),
		'edit_item'     => __( 'Edit Subject', 'tutorconnect' ),
		'menu_name'     => __( 'Subjects', 'tutorconnect' ),
	);
	register_post_type( 'subject', array(
		'labels'        => $labels,
		'public'        => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-welcome-learn-more',
		'has_archive'   => true,
		'rewrite'       => array( 'slug' => 'subject-library' ),
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
		'menu_position' => 20,
	) );
}
add_action( 'init', 'tutorconnect_register_subject_post_type', 20 );

/**
 * Find or safely create a required page and apply its template.
 */
function tutorconnect_install_page( $title, $slug, $template = 'default' ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( ! $page ) {
		$page_id = wp_insert_post( array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		), true );
		if ( is_wp_error( $page_id ) ) { return 0; }
	} else {
		$page_id = (int) $page->ID;
		if ( 'publish' !== $page->post_status ) {
			wp_update_post( array( 'ID' => $page_id, 'post_status' => 'publish' ) );
		}
	}
	if ( 'default' !== $template ) { update_post_meta( $page_id, '_wp_page_template', $template ); }
	return $page_id;
}

/**
 * Build the complete starter site. Existing page content is never overwritten.
 */
function tutorconnect_install_site() {
	$pages = array(
		'home'          => tutorconnect_install_page( 'Home', 'home' ),
		'about'         => tutorconnect_install_page( 'About', 'about', 'page-templates/template-about.php' ),
		'subjects'      => tutorconnect_install_page( 'Subjects', 'subjects', 'page-templates/template-subjects.php' ),
		'how-it-works'  => tutorconnect_install_page( 'How It Works', 'how-it-works', 'page-templates/template-how-it-works.php' ),
		'pricing'       => tutorconnect_install_page( 'Pricing', 'pricing', 'page-templates/template-pricing.php' ),
		'contact'       => tutorconnect_install_page( 'Contact', 'contact', 'page-templates/template-contact.php' ),
		'registration'  => tutorconnect_install_page( 'Registration', 'registration', 'page-templates/template-booking.php' ),
		'student-login' => tutorconnect_install_page( 'Student Login', 'student-login', 'page-templates/template-student-login.php' ),
		'blog'          => tutorconnect_install_page( 'Learning Resources', 'blog' ),
	);

	if ( $pages['home'] ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $pages['home'] );
	}
	if ( $pages['blog'] ) { update_option( 'page_for_posts', (int) $pages['blog'] ); }

	tutorconnect_register_subject_post_type();
	flush_rewrite_rules();
	update_option( 'tutorconnect_setup_version', '1.9.1' );
	set_transient( 'tutorconnect_setup_complete', 1, 60 );
}
add_action( 'after_switch_theme', 'tutorconnect_install_site' );

/** Run once after an in-place update of an already active theme. */
function tutorconnect_maybe_install_site() {
	if ( '1.9.1' !== get_option( 'tutorconnect_setup_version' ) ) { tutorconnect_install_site(); }
}
add_action( 'admin_init', 'tutorconnect_maybe_install_site' );

function tutorconnect_setup_notice() {
	if ( ! get_transient( 'tutorconnect_setup_complete' ) ) { return; }
	delete_transient( 'tutorconnect_setup_complete' );
	echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Tutlynx setup is complete. Pages, homepage, blog, and Subjects are ready.', 'tutorconnect' ) . '</p></div>';
}
add_action( 'admin_notices', 'tutorconnect_setup_notice' );

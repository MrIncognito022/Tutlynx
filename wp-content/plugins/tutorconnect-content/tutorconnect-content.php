<?php
/**
 * Plugin Name: Tutlynx Content
 * Plugin URI: https://tutlynx.com/
 * Description: Portable subject content types for the Tutlynx website.
 * Version: 1.1.0
 * Author: Tutlynx
 * Author URI: https://tutlynx.com/
 * Requires at least: 6.4
 * Tested up to: 6.9
 * Requires PHP: 7.4
 * Text Domain: tutorconnect-content
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function tutorconnect_content_register_subject() {
	$labels = array(
		'name' => __( 'Subjects', 'tutorconnect-content' ), 'singular_name' => __( 'Subject', 'tutorconnect-content' ),
		'add_new_item' => __( 'Add New Subject', 'tutorconnect-content' ), 'edit_item' => __( 'Edit Subject', 'tutorconnect-content' ),
		'new_item' => __( 'New Subject', 'tutorconnect-content' ), 'view_item' => __( 'View Subject', 'tutorconnect-content' ),
		'search_items' => __( 'Search Subjects', 'tutorconnect-content' ), 'not_found' => __( 'No subjects found', 'tutorconnect-content' ),
		'menu_name' => __( 'Subjects', 'tutorconnect-content' ),
	);
	register_post_type( 'subject', array(
		'labels' => $labels, 'public' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-welcome-learn-more',
		'has_archive' => true, 'rewrite' => array( 'slug' => 'subjects' ),
		'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
		'menu_position' => 20,
	) );
}
add_action( 'init', 'tutorconnect_content_register_subject' );
function tutorconnect_content_activate() { tutorconnect_content_register_subject(); flush_rewrite_rules(); }
register_activation_hook( __FILE__, 'tutorconnect_content_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

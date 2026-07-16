<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tutorconnect_theme_setup() {
	load_theme_textdomain( 'tutorconnect', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support( 'custom-logo', array( 'height' => 64, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'tutorconnect' ),
		'footer'  => __( 'Footer Menu', 'tutorconnect' ),
		'legal'   => __( 'Legal Menu', 'tutorconnect' ),
	) );
}
add_action( 'after_setup_theme', 'tutorconnect_theme_setup' );

function tutorconnect_widgets_init() {
	register_sidebar( array(
		'name' => __( 'Blog Sidebar', 'tutorconnect' ), 'id' => 'blog-sidebar',
		'before_widget' => '<section id="%1$s" class="widget %2$s">', 'after_widget' => '</section>',
		'before_title' => '<h2 class="widget-title">', 'after_title' => '</h2>',
	) );
}
add_action( 'widgets_init', 'tutorconnect_widgets_init' );

function tutorconnect_mobile_register_menu_item( $items, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$items .= '<li class="menu-item menu-register-item"><button type="button" data-register-open>' . esc_html__( 'Register', 'tutorconnect' ) . '</button></li>';
	}
	return $items;
}
add_filter( 'wp_nav_menu_items', 'tutorconnect_mobile_register_menu_item', 10, 2 );

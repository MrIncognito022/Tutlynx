<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function tutorconnect_sanitize_checkbox( $value ) { return (bool) $value; }
function tutorconnect_sanitize_font( $value ) {
	$allowed = array( 'system' => 'system', 'serif' => 'serif', 'humanist' => 'humanist' );
	return isset( $allowed[ $value ] ) ? $value : 'system';
}
function tutorconnect_customize_register( $wp_customize ) {
	$sections = array(
		'contact' => array( __( 'Contact Information', 'tutorconnect' ), 30 ), 'homepage' => array( __( 'Homepage Hero', 'tutorconnect' ), 31 ),
		'tutor' => array( __( 'Tutor Information', 'tutorconnect' ), 32 ), 'booking' => array( __( 'Registration', 'tutorconnect' ), 33 ),
		'whatsapp' => array( __( 'WhatsApp', 'tutorconnect' ), 34 ), 'social' => array( __( 'Social Media', 'tutorconnect' ), 35 ),
		'typography' => array( __( 'Typography', 'tutorconnect' ), 36 ), 'footer' => array( __( 'Footer', 'tutorconnect' ), 37 ),
	);
	foreach ( $sections as $id => $data ) { $wp_customize->add_section( 'tutorconnect_' . $id, array( 'title' => $data[0], 'priority' => $data[1] ) ); }
	$fields = array(
		'short_tagline' => array( 'homepage', __( 'Short site tagline', 'tutorconnect' ), 'sanitize_text_field', 'text', '' ),
		'email' => array( 'contact', __( 'Email address', 'tutorconnect' ), 'sanitize_email', 'email', 'support@tutlynx.com' ),
		'phone' => array( 'contact', __( 'Phone number', 'tutorconnect' ), 'sanitize_text_field', 'text', '' ),
		'location' => array( 'contact', __( 'Service area', 'tutorconnect' ), 'sanitize_text_field', 'text', 'Online — worldwide' ),
		'hero_heading' => array( 'homepage', __( 'Hero heading', 'tutorconnect' ), 'sanitize_text_field', 'text', 'Trusted Online Tutors for Pakistani Families Worldwide' ),
		'hero_description' => array( 'homepage', __( 'Hero description', 'tutorconnect' ), 'sanitize_textarea_field', 'textarea', 'Personalized one-to-one tutoring across international and national curricula, delivered by caring tutors who understand your child’s academic goals and family values.' ),
		'primary_cta_text' => array( 'homepage', __( 'Primary CTA text', 'tutorconnect' ), 'sanitize_text_field', 'text', 'Register Now' ),
		'primary_cta_url' => array( 'homepage', __( 'Primary CTA URL', 'tutorconnect' ), 'esc_url_raw', 'url', '' ),
		'secondary_cta_text' => array( 'homepage', __( 'Secondary CTA text', 'tutorconnect' ), 'sanitize_text_field', 'text', 'Explore Subjects' ),
		'secondary_cta_url' => array( 'homepage', __( 'Secondary CTA URL', 'tutorconnect' ), 'esc_url_raw', 'url', '' ),
		'tutor_name' => array( 'tutor', __( 'Tutor name', 'tutorconnect' ), 'sanitize_text_field', 'text', '' ),
		'tutor_intro' => array( 'tutor', __( 'Short introduction', 'tutorconnect' ), 'sanitize_textarea_field', 'textarea', 'We connect students with experienced, caring tutors who teach with clarity, encourage questions, and adapt each lesson to the learner.' ),
		'tutor_bio' => array( 'tutor', __( 'Longer biography', 'tutorconnect' ), 'wp_kses_post', 'textarea', '' ),
		'booking_text' => array( 'booking', __( 'Registration CTA text', 'tutorconnect' ), 'sanitize_text_field', 'text', 'Register Now' ),
		'booking_url' => array( 'booking', __( 'Registration page URL', 'tutorconnect' ), 'esc_url_raw', 'url', '' ),
		'whatsapp' => array( 'whatsapp', __( 'WhatsApp number (with country code)', 'tutorconnect' ), 'sanitize_text_field', 'text', '' ),
		'whatsapp_message' => array( 'whatsapp', __( 'Default message', 'tutorconnect' ), 'sanitize_textarea_field', 'textarea', 'Hello, I would like to ask about online lessons.' ),
		'footer_description' => array( 'footer', __( 'Footer description', 'tutorconnect' ), 'sanitize_textarea_field', 'textarea', 'Personalized one-to-one online tutoring for Pakistani families around the world.' ),
		'copyright' => array( 'footer', __( 'Copyright text', 'tutorconnect' ), 'sanitize_text_field', 'text', '' ),
	);
	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting( 'tutorconnect_' . $id, array( 'default' => $field[4], 'sanitize_callback' => $field[2], 'transport' => 'refresh' ) );
		$wp_customize->add_control( 'tutorconnect_' . $id, array( 'section' => 'tutorconnect_' . $field[0], 'label' => $field[1], 'type' => $field[3] ) );
	}
	$wp_customize->add_setting( 'tutorconnect_whatsapp_enabled', array( 'default' => true, 'sanitize_callback' => 'tutorconnect_sanitize_checkbox' ) );
	$wp_customize->add_control( 'tutorconnect_whatsapp_enabled', array( 'section' => 'tutorconnect_whatsapp', 'label' => __( 'Show floating button', 'tutorconnect' ), 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'tutorconnect_hero_image', array( 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'tutorconnect_hero_image', array( 'section' => 'tutorconnect_homepage', 'label' => __( 'Hero image', 'tutorconnect' ), 'mime_type' => 'image' ) ) );
	$wp_customize->add_setting( 'tutorconnect_tutor_photo', array( 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'tutorconnect_tutor_photo', array( 'section' => 'tutorconnect_tutor', 'label' => __( 'Tutor photo', 'tutorconnect' ), 'mime_type' => 'image' ) ) );
	foreach ( array( 'facebook', 'instagram', 'tiktok', 'youtube', 'linkedin' ) as $network ) {
		$wp_customize->add_setting( 'tutorconnect_' . $network, array( 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( 'tutorconnect_' . $network, array( 'section' => 'tutorconnect_social', 'label' => ucfirst( $network ) . ' URL', 'type' => 'url' ) );
	}
	$numbers = array( 'body_size' => array( 'Body font size', 17, 15, 21 ), 'line_height' => array( 'Body line height × 10', 17, 14, 20 ), 'h1_size' => array( 'H1 size', 52, 34, 72 ), 'h2_size' => array( 'H2 size', 38, 28, 54 ), 'h3_size' => array( 'H3 size', 24, 20, 34 ), 'content_width' => array( 'Reading width (px)', 760, 620, 900 ) );
	foreach ( $numbers as $id => $data ) {
		$wp_customize->add_setting( 'tutorconnect_' . $id, array( 'default' => $data[1], 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( 'tutorconnect_' . $id, array( 'section' => 'tutorconnect_typography', 'label' => __( $data[0], 'tutorconnect' ), 'type' => 'number', 'input_attrs' => array( 'min' => $data[2], 'max' => $data[3], 'step' => 1 ) ) );
	}
	foreach ( array( 'body_font' => __( 'Body font family', 'tutorconnect' ), 'heading_font' => __( 'Heading font family', 'tutorconnect' ) ) as $id => $label ) {
		$wp_customize->add_setting( 'tutorconnect_' . $id, array( 'default' => 'system', 'sanitize_callback' => 'tutorconnect_sanitize_font' ) );
		$wp_customize->add_control( 'tutorconnect_' . $id, array( 'section' => 'tutorconnect_typography', 'label' => $label, 'type' => 'select', 'choices' => array( 'system' => __( 'System sans-serif', 'tutorconnect' ), 'serif' => __( 'Classic serif', 'tutorconnect' ), 'humanist' => __( 'Humanist sans-serif', 'tutorconnect' ) ) ) );
	}
}
add_action( 'customize_register', 'tutorconnect_customize_register' );

function tutorconnect_custom_properties() {
	$body = min( 21, max( 15, absint( tutorconnect_mod( 'body_size', 17 ) ) ) );
	$line = min( 20, max( 14, absint( tutorconnect_mod( 'line_height', 17 ) ) ) ) / 10;
	$h1 = min( 72, max( 34, absint( tutorconnect_mod( 'h1_size', 52 ) ) ) );
	$h2 = min( 54, max( 28, absint( tutorconnect_mod( 'h2_size', 38 ) ) ) );
	$h3 = min( 34, max( 20, absint( tutorconnect_mod( 'h3_size', 24 ) ) ) );
	$width = min( 900, max( 620, absint( tutorconnect_mod( 'content_width', 760 ) ) ) );
	$fonts = array( 'system' => 'Inter,ui-sans-serif,system-ui,sans-serif', 'serif' => 'Georgia,Times New Roman,serif', 'humanist' => 'Trebuchet MS,Segoe UI,sans-serif' );
	$body_font = $fonts[ tutorconnect_sanitize_font( tutorconnect_mod( 'body_font', 'system' ) ) ];
	$heading_font = $fonts[ tutorconnect_sanitize_font( tutorconnect_mod( 'heading_font', 'serif' ) ) ];
	wp_add_inline_style( 'tutorconnect-style', ":root{--body-size:{$body}px;--line-height:{$line};--h1-size:{$h1}px;--h2-size:{$h2}px;--h3-size:{$h3}px;--reading-width:{$width}px;--body-font:{$body_font};--heading-font:{$heading_font}}" );
}
add_action( 'wp_enqueue_scripts', 'tutorconnect_custom_properties', 20 );

function tutorconnect_menu_fallback() {
	if ( current_user_can( 'edit_theme_options' ) ) { echo '<ul id="primary-menu" class="menu"><li><a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Create your menu', 'tutorconnect' ) . '</a></li></ul>'; }
}

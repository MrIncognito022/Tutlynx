<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'tutorconnect' ); ?></a>
<header class="site-header" id="site-header"><div class="container header-inner">
	<div class="site-branding"><?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?><a class="default-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/tutlynx-logo.svg' ); ?>" width="220" height="56" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"></a><?php } ?></div>
	<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu"><span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'tutorconnect' ); ?></span><span></span><span></span><span></span></button>
	<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'tutorconnect' ); ?>">
	<?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_id' => 'primary-menu', 'container' => false, 'fallback_cb' => 'tutorconnect_menu_fallback' ) ); ?>
	</nav>
	<button class="button register-trigger header-cta" type="button" data-register-open><?php esc_html_e( 'Register', 'tutorconnect' ); ?></button>
</div></header>

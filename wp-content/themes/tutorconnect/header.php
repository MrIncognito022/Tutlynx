<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'tutorconnect' ); ?></a>
<header class="site-header" id="site-header">
	<div class="container header-inner">
		<div class="site-branding"><?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?><a class="default-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/tutlynx-logo.svg' ); ?>" width="220" height="56" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"></a><?php } ?></div>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu"><span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'tutorconnect' ); ?></span><span></span><span></span><span></span></button>
		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'tutorconnect' ); ?>">
			<ul id="primary-menu" class="menu">
				<li class="menu-item<?php echo is_front_page() ? ' current-menu-item' : ''; ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Home', 'tutorconnect' ); ?></a></li>
				<li class="menu-item<?php echo is_page( 'about' ) ? ' current-menu-item' : ''; ?>"><a href="<?php echo esc_url( tutorconnect_page_url( 'about' ) ); ?>"<?php echo is_page( 'about' ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'About', 'tutorconnect' ); ?></a></li>
				<li class="menu-item<?php echo is_page( 'subjects' ) ? ' current-menu-item' : ''; ?>"><a href="<?php echo esc_url( tutorconnect_page_url( 'subjects' ) ); ?>"<?php echo is_page( 'subjects' ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Subjects', 'tutorconnect' ); ?></a></li>
				<li class="menu-item<?php echo is_page( 'how-it-works' ) ? ' current-menu-item' : ''; ?>"><a href="<?php echo esc_url( tutorconnect_page_url( 'how-it-works' ) ); ?>"<?php echo is_page( 'how-it-works' ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'How It Works', 'tutorconnect' ); ?></a></li>
				<li class="menu-item<?php echo is_page( 'pricing' ) ? ' current-menu-item' : ''; ?>"><a href="<?php echo esc_url( tutorconnect_page_url( 'pricing' ) ); ?>"<?php echo is_page( 'pricing' ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Pricing', 'tutorconnect' ); ?></a></li>
				<li class="menu-item<?php echo is_page( 'contact' ) ? ' current-menu-item' : ''; ?>"><a href="<?php echo esc_url( tutorconnect_page_url( 'contact' ) ); ?>"<?php echo is_page( 'contact' ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Contact', 'tutorconnect' ); ?></a></li>
				<li class="menu-item menu-register-item"><button type="button" data-register-open><?php esc_html_e( 'Register', 'tutorconnect' ); ?></button></li>
			</ul>
		</nav>
		<button class="button register-trigger header-cta" type="button" data-register-open><?php esc_html_e( 'Register', 'tutorconnect' ); ?></button>
	</div>
</header>
<?php get_template_part( 'template-parts/register-modal' ); ?>

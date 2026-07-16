<?php get_header(); ?><main id="main"><?php tutorconnect_breadcrumbs(); while ( have_posts() ) { the_post(); get_template_part( 'template-parts/content', 'page' ); if ( comments_open() || get_comments_number() ) { comments_template(); } } ?></main><?php get_footer(); ?>


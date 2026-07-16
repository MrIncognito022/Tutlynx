<?php /* Template Name: Subjects */ get_header(); ?><main id="main"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'page' ); endwhile; get_template_part( 'template-parts/subjects' ); get_template_part( 'template-parts/final-cta' ); ?></main><?php get_footer(); ?>


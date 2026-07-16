<?php get_header(); ?><main id="main"><?php
foreach ( array( 'hero', 'benefits', 'curricula', 'subjects', 'how-it-works', 'about-tutor', 'why-choose', 'cta', 'international', 'faq', 'final-cta' ) as $section ) { get_template_part( 'template-parts/' . $section ); }
if ( have_posts() ) { while ( have_posts() ) { the_post(); if ( trim( get_the_content() ) ) { echo '<section class="section page-builder-content"><div class="container entry-content">'; the_content(); echo '</div></section>'; } } }
?></main><?php get_footer(); ?>

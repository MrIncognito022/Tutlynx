<?php
$subject_defaults = array(
	array( 'Mathematics', 'Build strong foundations, solve problems confidently, and prepare for exams.', '<path d="M4 7h16M7 4v6M17 4v6M5 14h4v4H5zM15 14h4v4h-4z"/>' ),
	array( 'Physics', 'Understand complex ideas through clear explanations and guided practice.', '<path d="M12 3v18M3 12h18"/><circle cx="12" cy="12" r="4"/><path d="M5.6 5.6c3 1 9.8 8 12.8 12.8M18.4 5.6c-3 1-9.8 8-12.8 12.8"/>' ),
	array( 'Chemistry', 'Connect scientific concepts with calculations, experiments, and exam technique.', '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3M7 16h10"/>' ),
	array( 'Biology', 'Learn key processes, terminology, and application with visual, structured support.', '<path d="M19 3C10 4 5 9 5 16c4 1 9-1 12-5M5 21c2-6 6-10 12-13"/>' ),
	array( 'English', 'Improve reading, writing, comprehension, grammar, and confident communication.', '<path d="M4 5.5A3.5 3.5 0 0 1 7.5 2H11v17H7.5A3.5 3.5 0 0 0 4 22zM20 5.5A3.5 3.5 0 0 0 16.5 2H13v17h3.5A3.5 3.5 0 0 1 20 22z"/>' ),
	array( 'Exam Preparation', 'Turn knowledge into marks with revision plans, practice, and feedback.', '<path d="M7 3h10v18H7zM10 7h4M10 11h4M10 15h2"/><path d="m15 16 1.5 1.5L20 14"/>' ),
);
?>
<section class="section subjects-section" id="subjects">
	<div class="container">
		<div class="section-heading">
			<div><p class="eyebrow">Subjects that make a difference</p><h2>Expert support for every academic challenge</h2></div>
			<p>Focused lessons follow the student’s curriculum, current level, and pace—so every session has a clear purpose.</p>
		</div>
		<div class="card-grid subjects-grid">
			<?php
			$subjects = post_type_exists( 'subject' ) ? new WP_Query( array( 'post_type' => 'subject', 'posts_per_page' => 6, 'no_found_rows' => true ) ) : null;
			if ( $subjects && $subjects->have_posts() ) :
				while ( $subjects->have_posts() ) : $subjects->the_post();
					$index = $subjects->current_post;
					$tone  = ( $index % 3 ) + 1;
					?>
					<article class="subject-card subject-tone-<?php echo esc_attr( $tone ); ?>">
						<div class="subject-card-top"><span class="subject-icon subject-letter" aria-hidden="true"><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span><span class="subject-index"><?php echo esc_html( str_pad( (string) $index + 1, 2, '0', STR_PAD_LEFT ) ); ?></span></div>
						<div class="card-body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( get_the_excerpt() ); ?></p><a class="text-link" href="<?php the_permalink(); ?>"><span>Explore subject</span><?php echo tutorconnect_icon( 'arrow' ); ?></a></div>
					</article>
				<?php endwhile; wp_reset_postdata();
			else :
				foreach ( $subject_defaults as $index => $subject ) : ?>
					<article class="subject-card subject-tone-<?php echo esc_attr( ( $index % 3 ) + 1 ); ?>">
						<div class="subject-card-top"><span class="subject-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $subject[2]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></span><span class="subject-index"><?php echo esc_html( str_pad( (string) $index + 1, 2, '0', STR_PAD_LEFT ) ); ?></span></div>
						<div class="card-body"><h3><?php echo esc_html( $subject[0] ); ?></h3><p><?php echo esc_html( $subject[1] ); ?></p><button class="text-link register-trigger" type="button" data-register-open><span>Find a tutor</span><?php echo tutorconnect_icon( 'arrow' ); ?></button></div>
					</article>
				<?php endforeach;
			endif; ?>
		</div>
		<div class="section-action"><a class="button button-secondary" href="<?php echo esc_url( tutorconnect_page_url( 'subjects' ) ); ?>">View all subjects <span aria-hidden="true">→</span></a></div>
	</div>
</section>

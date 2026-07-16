<?php
$tutlynx_subjects = array(
	array( 'Mathematics', 'Build accurate methods, stronger problem-solving, and confidence across key mathematical topics.', array( 'Number & algebra', 'Geometry', 'Exam technique' ), '<path d="M4 7h16M7 4v6M17 4v6M5 14h4v4H5zM15 14h4v4h-4z"/>' ),
	array( 'Physics', 'Make challenging physical concepts easier to understand through clear explanation and guided practice.', array( 'Mechanics', 'Electricity', 'Calculations' ), '<path d="M12 3v18M3 12h18"/><circle cx="12" cy="12" r="4"/><path d="M5.6 5.6c3 1 9.8 8 12.8 12.8M18.4 5.6c-3 1-9.8 8-12.8 12.8"/>' ),
	array( 'Chemistry', 'Connect theory, equations, calculations, and experimental concepts in a structured way.', array( 'Atomic structure', 'Reactions', 'Organic chemistry' ), '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3M7 16h10"/>' ),
	array( 'Biology', 'Understand important processes and terminology while learning to apply knowledge effectively.', array( 'Cells & systems', 'Genetics', 'Ecology' ), '<path d="M19 3C10 4 5 9 5 16c4 1 9-1 12-5M5 21c2-6 6-10 12-13"/>' ),
	array( 'English', 'Develop reading, writing, comprehension, grammar, and more confident written communication.', array( 'Comprehension', 'Writing', 'Language skills' ), '<path d="M4 5.5A3.5 3.5 0 0 1 7.5 2H11v17H7.5A3.5 3.5 0 0 0 4 22zM20 5.5A3.5 3.5 0 0 0 16.5 2H13v17h3.5A3.5 3.5 0 0 1 20 22z"/>' ),
	array( 'Computer Science', 'Learn computational thinking, programming concepts, algorithms, and curriculum theory.', array( 'Programming', 'Algorithms', 'Computer systems' ), '<path d="m8 9-3 3 3 3M16 9l3 3-3 3M14 5l-4 14"/>' ),
	array( 'Exam Preparation', 'Turn subject knowledge into stronger exam performance through focused revision and practice.', array( 'Revision planning', 'Past papers', 'Time management' ), '<path d="M7 3h10v18H7zM10 7h4M10 11h4M10 15h2"/><path d="m15 16 1.5 1.5L20 14"/>' ),
	array( 'School Support', 'Receive structured help with schoolwork, difficult topics, study routines, and academic confidence.', array( 'Homework support', 'Topic review', 'Study skills' ), '<path d="M4 6.5 12 3l8 3.5-8 3.5zM6 9v6c3 2 9 2 12 0V9M20 7v7"/>' ),
);
?>
<section class="subjects-catalogue" id="all-subjects">
	<div class="container">
		<div class="catalogue-heading"><div><p class="eyebrow">Explore subjects</p><h2>Academic support built around the learner</h2></div><p>Choose one subject or combine several. Lessons can follow international curricula and South Asian education boards.</p></div>
		<div class="card-grid subjects-grid catalogue-subject-grid">
			<?php
			$query = post_type_exists( 'subject' ) ? new WP_Query( array( 'post_type' => 'subject', 'posts_per_page' => 12, 'no_found_rows' => true ) ) : null;
			if ( $query && $query->have_posts() ) :
				while ( $query->have_posts() ) : $query->the_post();
					$index = $query->current_post;
					?>
					<article class="subject-card subject-tone-<?php echo esc_attr( ( $index % 3 ) + 1 ); ?>">
						<div class="subject-card-top"><span class="subject-icon subject-letter" aria-hidden="true"><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span><span class="subject-index"><?php echo esc_html( str_pad( (string) $index + 1, 2, '0', STR_PAD_LEFT ) ); ?></span></div>
						<div class="card-body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( get_the_excerpt() ); ?></p><a class="text-link" href="<?php the_permalink(); ?>"><span>View subject</span><?php echo tutorconnect_icon( 'arrow' ); ?></a></div>
					</article>
				<?php endwhile; wp_reset_postdata();
			else :
				foreach ( $tutlynx_subjects as $index => $subject ) : ?>
					<article class="subject-card subject-tone-<?php echo esc_attr( ( $index % 3 ) + 1 ); ?>">
						<div class="subject-card-top"><span class="subject-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $subject[3]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></span><span class="subject-index"><?php echo esc_html( str_pad( (string) $index + 1, 2, '0', STR_PAD_LEFT ) ); ?></span></div>
						<div class="card-body"><h3><?php echo esc_html( $subject[0] ); ?></h3><p><?php echo esc_html( $subject[1] ); ?></p><ul class="subject-topic-list"><?php foreach ( $subject[2] as $topic ) : ?><li><?php echo esc_html( $topic ); ?></li><?php endforeach; ?></ul><button class="text-link register-trigger" type="button" data-register-open><span>Select this subject</span><?php echo tutorconnect_icon( 'arrow' ); ?></button></div>
					</article>
				<?php endforeach;
			endif; ?>
		</div>
	</div>
</section>

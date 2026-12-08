<?php
	$terms = get_the_terms( get_the_ID(), 'product_cat' );
	if( $terms !== false ) {
		// Check is a course
		$terms_filtered = array_filter( $terms, fn( $t ) => $t->slug === "courses-masterclasses" );
		if( count( $terms_filtered) > 0 ) {
			?>
				<?php if( $course_structure = get_field('column_one', get_the_ID()) ) { ?>
					<div class="wp-block-course-information-structure wp-block-group alignwide has-white-background-color has-background is-layout-flow wp-block-group-is-layout-flow" style="">
						<h3 class="wp-block-heading">What You’ll Learn</h3>
						<div class="what-youll-learn-two-columns"><?php print $course_structure; ?></div>
					</div>
				<?php } ?>
			<?php
		}
	}

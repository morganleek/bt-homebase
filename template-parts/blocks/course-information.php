<?php
	$terms = get_the_terms( get_the_ID(), 'product_cat' );
	if( $terms !== false ) {
		// Check is a course
		$terms_filtered = array_filter( $terms, fn( $t ) => $t->slug === "courses-masterclasses" );
		if( count( $terms_filtered) > 0 ) {
			?>
				<div class="wp-block-course-information-details wp-block-group alignwide has-white-background-color has-background is-layout-flow wp-block-group-is-layout-flow" style="">
					<div class="wp-block-course-information-column">
						<h3 class="wp-block-heading">Details</h3>
						<div class="tabular">
							<?php
								if( $course_duration = get_field('course_duration', get_the_ID()) ) {
									print "<div>
										<h5>Duration</h5>
										<p>$course_duration</p>
									</div>";
								}
	
								if( $course_time = get_field('course_time' , get_the_ID()) ) {
									print "<div>
										<h5>Time</h5>
										<p>$course_time</p>
									</div>";
								}
	
								if( $course_location = get_field('course_location', get_the_ID()) ) {
									print "<div>
										<h5>Location</h5>
										<p>$course_location</p>
									</div>";
								}
	
								if( $course_cost = get_field('course_cost', get_the_ID()) ) {
									print "<div>
										<h5>Cost</h5>
										<p>$course_cost</p>
									</div>";
								}
	
								if( $course_payment_options = get_field('course_payment_options', get_the_ID()) ) {
									print "<div>
										<h5>Payment Options</h5>
										<p>$course_payment_options</p>
									</div>";
								}
							?>
						</div>
					</div>
					<div class="wp-block-course-information-column">
						<h3>Your Presenter</h3>
						<?php 
							if( $presenters = get_field( 'presenters', get_the_ID() ) ) {
								foreach( $presenters as $presenter ) {
									?>
										<div class="presenter-wrapper">
											<img src="<?php print $presenter['presenter_image']['sizes']['thumbnail']; ?>" alt="<?php print $presenter['presenter_name']; ?>" />
											<h4><?php print $presenter['presenter_name']; ?></h4>
										</div>
										<div>
											<?php print $presenter['presenter_bio']; ?>
										</div>
									<?php
								}
							}
						?>
					</div>
				</div>
			<?php
		}
	}


	
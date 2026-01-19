<?php
$taxonomies = get_terms(
	array(
		'taxonomy'   => 'category_solutions',
		'hide_empty' => false,
	)
);

if ( ! empty( $taxonomies ) ) {
	foreach ( $taxonomies as $index => $category ) {
		if ( 0 === $category->parent ) {
			$orientation = ( 0 !== $index % 2 ) ? 'right' : 'left';
			if ( function_exists( 'get_field' ) ) {
				$category_image = get_field( 'category_solutions_featured_image', $category );
			}
			ob_start();
			?>
	<div style="height:30px" aria-hidden="true" class="wp-block-spacer"></div>
		<div class="category-solutions alignwide">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php print $category->name; ?></h2>
		<!-- /wp:heading -->

		<!--
		wp:media-text {
			"mediaPosition":"<?php print $orientation; ?>",
			"mediaId":<?php print $category_image['id']; ?>,
			"mediaLink":"<?php print $category_image['url']; ?>",
			"mediaType":"image"
		}
		-->
		<div class="wp-block-media-text has-media-on-the-<?php print $orientation; ?> is-stacked-on-mobile">
		<div class="wp-block-media-text__content">
			<!-- wp:paragraph {"placeholder":"Content…"} -->
			<p><?php print $category->description; ?></p>
			<!-- /wp:paragraph -->

			<?php
			$cat_posts = get_posts(
				array(
					'post_type' => 'solutions',
					'taxonomy'  => 'category_solutions',
					'term'      => $category->slug,
					'nopaging'  => true, // to show all posts in this taxonomy, could also use 'numberposts' => -1 instead
					'orderby'   => 'date',
					'order'     => 'ASC',
				)
			);

			if ( $cat_posts ) {
				?>
		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading">Our Solutions</h3>
		<!-- /wp:heading -->
				<?php
				print '<ul>';
				foreach ( $cat_posts as $current_post ) {
					// var_dump( $current_post );
					printf(
						'<li><a href="%1$s">%2$s</a></li>',
						get_the_permalink( $current_post->ID ),
						$current_post->post_title
					);
				}
				print '</ul>';
			}
			?>
		</div>

		<figure class="wp-block-media-text__media">
			<?php print wp_get_attachment_image( $category_image['id'], 'large', false, array( 'class' => 'wp-image-' . $category_image['id'] ) ); ?>
		</figure>
		</div>
		<!-- /wp:media-text -->
	</div>
			<?php
			$final_content = ob_get_clean();
			print do_blocks( $final_content );
		}
	}
}

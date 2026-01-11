<?php
require_once get_stylesheet_directory() . '/inc/post-type-solutions.php';

function bf_enqueue_child_scripts() {
	wp_enqueue_script(
		'child-theme-scripts',
		get_stylesheet_directory_uri() . '/assets/scripts.js',
		array( 'jquery' ),
		filemtime( get_stylesheet_directory() . '/assets/scripts.js' ),
		true
	);
	wp_enqueue_style( 'child-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'bf_enqueue_child_scripts' );

function add_file_types_to_uploads( $file_types ) {
	$new_filetypes        = array();
	$new_filetypes['svg'] = 'image/svg+xml';
	$file_types           = array_merge( $file_types, $new_filetypes );
	return $file_types;
}
add_filter( 'upload_mimes', 'add_file_types_to_uploads' );

function autofill_parent_category_filter( $filters, $block_instance ) {
	if ( isset( $filters['category'] ) ) {
		// Get top-level product categories (parent categories only).
		$categories = get_terms(
			array(
				'taxonomy'   => 'category',
				'parent'     => 0,
				'orderby'    => 'name',
				'order'      => 'ASC',
				'hide_empty' => false,
			)
		);

		// If categories are fetched successfully, populate the filter options.
		if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) {
			$options = array();
			foreach ( $categories as $category ) {
				$options[] = array(
					'label' => $category->name,
					'value' => $category->term_id,
				);
			}

			// Assign options to filter.
			$filters['product_cat']['options'] = $options;
		} else {
			error_log( 'No categories found or error fetching categories.' );
		}
	}

	return $filters;
}

// add_action(
// 'init',
// function () {
// $blocks = WP_Block_Type_Registry::get_instance()->get_all_registered();
// var_dump( 'Bloques registrados: ' . implode( ', ', array_keys( $blocks ) ) );
// wp_die();
// },
// 21
// );
//
add_action(
	'init',
	function () {
		register_block_type(
			'my-plugin/server-block',
			array(
				'render_callback' => function ( $attributes ) {
					$wrapper_attributes = get_block_wrapper_attributes();

					return sprintf(
						'<div %1$s>Server content</div>',
						$wrapper_attributes
					);
				},
				'supports'        => array(
					'auto_register' => true,
					'color'         => array(
						'background' => true,
					),
				),
			)
		);
	}
);

add_action(
	'init',
	function () {
		register_block_type( get_stylesheet_directory() . '/blocks/solutions/block.json' );
	}
);

function enqueue_solutions_block_assets() {
	wp_enqueue_style(
		'solutions-block-style',
		get_stylesheet_directory_uri() . '/blocks/solutions/style.css',
		array(),
		'1.0'
	);
}
	add_action( 'enqueue_block_assets', 'enqueue_solutions_block_assets' );

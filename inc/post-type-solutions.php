<?php
// Hooks para registrar el CPT y las taxonomías
add_action( 'init', 'registrar_cpt_solutions' );
add_action( 'init', 'registrar_taxonomia_categoria' );
add_action( 'init', 'bf_register_solutions_tags' );

// Registrar el Custom Post Type "Solutions"
function registrar_cpt_solutions() {
	$labels = array(
		'name'               => 'Solutions',
		'singular_name'      => 'Solution',
		'menu_name'          => 'Solutions',
		'name_admin_bar'     => 'Solution',
		'add_new'            => 'Add new Solution',
		'add_new_item'       => 'Add new Solution',
		'new_item'           => 'New Solution',
		'edit_item'          => 'Edit Solution',
		'view_item'          => 'Show Solution',
		'all_items'          => 'Show all solutions',
		'search_items'       => 'Seach Solutions',
		'not_found'          => 'No solutions found',
		'not_found_in_trash' => 'No solutions found on trash',
	);

	$args = array(
		'labels'        => $labels,
		'public'        => true,
		'has_archive'   => 'solutions',
		'rewrite'       => array(
			'slug'       => 'solutions/%category_solutions%',
			'with_front' => false,
		),
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-hammer',
		'menu_position' => 5,
	);

	register_post_type( 'solutions', $args );
	add_filter( 'post_type_link', 'bf_solutions_permalinks', 1, 2 );
}

// Registrar la taxonomía "Categoría" para las Solutions
function registrar_taxonomia_categoria() {
	$labels = array(
		'name'              => 'Categories',
		'singular_name'     => 'Category',
		'search_items'      => 'Search category',
		'all_items'         => 'Show all categories',
		'parent_item'       => 'Parent category',
		'parent_item_colon' => 'Parent category:',
		'edit_item'         => 'Edit category',
		'update_item'       => 'Update category',
		'add_new_item'      => 'Add new category',
		'new_item_name'     => 'New category name',
		'menu_name'         => 'Categories',
	);

	$args = array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => array(
			'slug'       => 'category_solutions',
			'with_front' => false,
		),
		'show_in_rest'      => true,
	);

	register_taxonomy( 'category_solutions', 'solutions', $args );
}

// Registrar la taxonomía "Etiquetas" para las Solutions
function bf_register_solutions_tags() {
	$labels = array(
		'name'          => 'Tags',
		'singular_name' => 'Tag',
		'search_items'  => 'Search tags',
		'popular_items' => 'Popular tags',
		'all_items'     => 'All tags',
		'edit_item'     => 'Edit tag',
		'update_item'   => 'Update tag',
		'add_new_item'  => 'Add new tag',
		'new_item_name' => 'New tag name',
		'menu_name'     => 'Tags',
	);

	$args = array(
		'hierarchical'          => false,
		'labels'                => $labels,
		'public'                => true,
		'show_ui'               => true,
		'show_admin_column'     => true,
		'update_count_callback' => '_update_post_term_count',
		'query_var'             => true,
		'rewrite'               => array( 'slug' => 'tags' ),
		'show_in_rest'          => true,
	);

	register_taxonomy( 'tag_solutions', 'solutions', $args );
}

function bf_after_setup_theme() {
	add_theme_support( 'post-thumbnails', array( 'solutions' ) );
	add_theme_support( 'wp-blocks' );
}
add_action( 'after_setup_theme', 'bf_after_setup_theme' );

function bf_solutions_permalinks( $post_link, $post ) {
	if ( is_object( $post ) && 'solutions' === $post->post_type ) {
		$terms = wp_get_object_terms( $post->ID, 'category_solutions' );
		if ( $terms ) {
			return str_replace( '%category_solutions%', $terms[0]->slug, $post_link );
		}
	}
	return $post_link;
}

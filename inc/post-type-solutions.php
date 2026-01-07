<?php
// Hooks para registrar el CPT y las taxonomías
add_action( 'init', 'registrar_cpt_solutions' );
add_action( 'init', 'registrar_taxonomia_categoria' );
add_action( 'init', 'registrar_taxonomia_etiquetas' );

// Registrar el Custom Post Type "Solutions"
function registrar_cpt_solutions() {
	$labels = array(
		'name'               => 'Solutions',
		'singular_name'      => 'Solution',
		'menu_name'          => 'Solutions',
		'name_admin_bar'     => 'Solution',
		'add_new'            => 'Añadir Nueva',
		'add_new_item'       => 'Añadir Nueva Solution',
		'new_item'           => 'Nueva Solution',
		'edit_item'          => 'Editar Solution',
		'view_item'          => 'Ver Solution',
		'all_items'          => 'Todas las Solutions',
		'search_items'       => 'Buscar Solutions',
		'not_found'          => 'No se encontraron Solutions.',
		'not_found_in_trash' => 'No se encontraron Solutions en la papelera.',
	);

	$args = array(
		'labels'        => $labels,
		'public'        => true,
		'has_archive'   => 'solutions',
		'rewrite'       => array(
			'slug'       => 'solutions/%categoria_solutions%',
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
		'name'              => 'Categorías',
		'singular_name'     => 'Categoría',
		'search_items'      => 'Buscar Categorías',
		'all_items'         => 'Todas las Categorías',
		'parent_item'       => 'Categoría Superior',
		'parent_item_colon' => 'Categoría Superior:',
		'edit_item'         => 'Editar Categoría',
		'update_item'       => 'Actualizar Categoría',
		'add_new_item'      => 'Añadir Nueva Categoría',
		'new_item_name'     => 'Nombre de la Nueva Categoría',
		'menu_name'         => 'Categorías',
	);

	$args = array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => array(
			'slug'       => 'categoria_solutions',
			'with_front' => false,
		),
		'show_in_rest'      => true,
	);

	register_taxonomy( 'categoria_solutions', 'solutions', $args );
}

// Registrar la taxonomía "Etiquetas" para las Solutions
function registrar_taxonomia_etiquetas() {
	$labels = array(
		'name'          => 'Etiquetas',
		'singular_name' => 'Etiqueta',
		'search_items'  => 'Buscar Etiquetas',
		'popular_items' => 'Etiquetas Populares',
		'all_items'     => 'Todas las Etiquetas',
		'edit_item'     => 'Editar Etiqueta',
		'update_item'   => 'Actualizar Etiqueta',
		'add_new_item'  => 'Añadir Nueva Etiqueta',
		'new_item_name' => 'Nombre de la Nueva Etiqueta',
		'menu_name'     => 'Etiquetas',
	);

	$args = array(
		'hierarchical'          => false,
		'labels'                => $labels,
		'show_ui'               => true,
		'show_admin_column'     => true,
		'update_count_callback' => '_update_post_term_count',
		'query_var'             => true,
		'rewrite'               => array( 'slug' => 'etiqueta' ),
		'show_in_rest'          => true,
	);

	register_taxonomy( 'etiqueta_solutions', 'solutions', $args );
}

function habilitar_imagen_destacada_para_solutions() {
	add_theme_support( 'post-thumbnails', array( 'solutions' ) );
}
add_action( 'after_setup_theme', 'habilitar_imagen_destacada_para_solutions' );

function bf_solutions_permalinks( $post_link, $post ) {
	if ( is_object( $post ) && 'solutions' === $post->post_type ) {
		$terms = wp_get_object_terms( $post->ID, 'categoria_solutions' );
		if ( $terms ) {
			return str_replace( '%categoria_solutions%', $terms[0]->slug, $post_link );
		}
	}
	return $post_link;
}

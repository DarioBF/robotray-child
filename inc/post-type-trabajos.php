<?php
// Hooks para registrar el CPT y las taxonomías
add_action( 'init', 'registrar_cpt_trabajos' );
add_action( 'init', 'registrar_taxonomia_categoria' );
add_action( 'init', 'registrar_taxonomia_etiquetas' );

// Registrar el Custom Post Type "Trabajos"
function registrar_cpt_trabajos() {
	$labels = array(
		'name'               => 'Trabajos',
		'singular_name'      => 'Trabajo',
		'menu_name'          => 'Trabajos',
		'name_admin_bar'     => 'Trabajo',
		'add_new'            => 'Añadir Nuevo',
		'add_new_item'       => 'Añadir Nuevo Trabajo',
		'new_item'           => 'Nuevo Trabajo',
		'edit_item'          => 'Editar Trabajo',
		'view_item'          => 'Ver Trabajo',
		'all_items'          => 'Todos los Trabajos',
		'search_items'       => 'Buscar Trabajos',
		'not_found'          => 'No se encontraron Trabajos.',
		'not_found_in_trash' => 'No se encontraron Trabajos en la papelera.',
	);

	$args = array(
		'labels'        => $labels,
		'public'        => true,
		'has_archive'   => 'trabajos',
		'rewrite'       => array(
			'slug'       => 'trabajos/%categoria_trabajos%',
			'with_front' => false,
		),
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-hammer',
		'menu_position' => 5,
	);

	register_post_type( 'trabajos', $args );
	add_filter( 'post_type_link', 'bf_trabajos_permalinks', 1, 2 );
}

// Registrar la taxonomía "Categoría" para los Trabajos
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
			'slug'       => 'categoria_trabajos',
			'with_front' => false,
		),
		'show_in_rest'      => true,
	);

	register_taxonomy( 'categoria_trabajos', 'trabajos', $args );
}

// Registrar la taxonomía "Etiquetas" para los Trabajos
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

	register_taxonomy( 'etiqueta_trabajos', 'trabajos', $args );
}

function habilitar_imagen_destacada_para_trabajos() {
	add_theme_support( 'post-thumbnails', array( 'trabajos' ) );
}
add_action( 'after_setup_theme', 'habilitar_imagen_destacada_para_trabajos' );

function bf_trabajos_permalinks( $post_link, $post ) {
	if ( is_object( $post ) && 'trabajos' === $post->post_type ) {
		$terms = wp_get_object_terms( $post->ID, 'categoria_trabajos' );
		if ( $terms ) {
			return str_replace( '%categoria_trabajos%', $terms[0]->slug, $post_link );
		}
	}
	return $post_link;
}

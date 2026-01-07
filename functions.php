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

function add_file_types_to_uploads($file_types){
$new_filetypes = array();
$new_filetypes['svg'] = 'image/svg+xml';
$file_types = array_merge($file_types, $new_filetypes );
return $file_types;
}
add_filter('upload_mimes', 'add_file_types_to_uploads');
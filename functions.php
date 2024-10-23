<?php
/**
 * Hemingway Blocks functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Hemingway Blocks
 * @since Hemingway Blocks 1.0
 */


/**
 * Declare theme supports.
 *
 * @since Hemingway Blocks 1.0
 * @return void
 */
function hemingway_blocks_setup() {
	add_editor_style( array( 'style.css' ) );
}
add_action( 'after_setup_theme', 'hemingway_blocks_setup' );


/**
 * Enqueue stylesheets.
 *
 * @since Hemingway Blocks 1.0
 * @return void
 */
function hemingway_blocks_styles() {
	wp_enqueue_style( 'hemingway-blocks-styles', get_template_directory_uri() . '/style.css', array(), wp_get_theme( 'hemingway-blocks' )->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'hemingway_blocks_styles' );


/**
 * Register block styles.
 */
if ( ! function_exists( 'hemingway_blocks_block_styles' ) ) :
	/**
	 * Register custom block styles
	 *
	 * @since Hemingway Blocks 1.0
	 * @return void
	 */
	function hemingway_blocks_block_styles() {

		register_block_style(
			'core/navigation',
			array(
				'name'	=> 'hemingway-blocks-navigation-slash-separator',
				'label'	=> __( 'Separate desktop menu items with slash', 'pulitzer' )
			)
		);
		
	}
endif;

add_action( 'init', 'hemingway_blocks_block_styles' );


/**
 * Enqueue block stylesheets.
 */
if ( ! function_exists( 'hemingway_blocks_block_stylesheets' ) ) :
	/**
	 * Enqueue custom block stylesheets
	 *
	 * @since Hemingway 1.0
	 * @return void
	 */
	function hemingway_blocks_block_stylesheets() {
		
		$hemingway_blocks_styled_blocks = array(
			'core/navigation' => 'navigation',
			'core/separator'  => 'separator',
		);

		foreach ( $hemingway_blocks_styled_blocks as $block_name_with_namespace => $block_name ) {
			wp_enqueue_block_style(
				$block_name_with_namespace,
				array(
					'handle' => 'hemingway-blocks-' . $block_name,
					'src'    => get_template_directory_uri() . '/assets/css/blocks/' . $block_name . '.css',
					'path'   => get_template_directory() . '/assets/css/blocks/' . $block_name . '.css',
				)
			);
		}

	}
endif;

add_action( 'init', 'hemingway_blocks_block_stylesheets' );
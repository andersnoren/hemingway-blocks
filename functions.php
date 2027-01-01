<?php
/**
 * Hemingway Blocks functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Hemingway_Blocks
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

	// The formats from Hemingway, so posts that use them keep their format.
	add_theme_support( 'post-formats', array( 'aside', 'quote', 'video' ) );
}
add_action( 'after_setup_theme', 'hemingway_blocks_setup' );


/**
 * Enqueue stylesheets.
 *
 * @since Hemingway Blocks 1.0
 * @return void
 */
function hemingway_blocks_styles() {
	wp_enqueue_style( 'hemingway-blocks-styles', get_template_directory_uri() . '/style.css', array(), wp_get_theme( get_template() )->get( 'Version' ) );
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
			'core/cover',
			array(
				'name'  => 'hemingway-blocks-cover-parallax',
				'label' => __( 'Parallax and fade on scroll', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/search',
			array(
				'name'  => 'hemingway-blocks-search-navigation-bar',
				'label' => __( 'Navigation bar', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/query-title',
			array(
				'name'  => 'hemingway-blocks-line-below',
				'label' => __( 'Line below', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/term-template',
			array(
				'name'  => 'hemingway-blocks-terms-separated-clickable',
				'label' => __( 'Separated, clickable items', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/navigation',
			array(
				'name'  => 'hemingway-blocks-navigation-slash-separator',
				'label' => __( 'Separate desktop menu items with slash', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/post-comments-link',
			array(
				'name'  => 'hemingway-blocks-comments-link-count',
				'label' => __( 'Icon and count', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/post-excerpt',
			array(
				'name'  => 'hemingway-blocks-clamp-lines-2',
				'label' => __( 'Clamp: 2 lines', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/post-excerpt',
			array(
				'name'  => 'hemingway-blocks-clamp-lines-3',
				'label' => __( 'Clamp: 3 lines', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/post-featured-image',
			array(
				'name'  => 'hemingway-blocks-featured-image-placeholder',
				'label' => __( 'Placeholder', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/post-template',
			array(
				'name'  => 'hemingway-blocks-posts-separated',
				'label' => __( 'Separate each item with a bar', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/post-template',
			array(
				'name'  => 'hemingway-blocks-posts-lined',
				'label' => __( 'Separate each item with a line', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			'core/post-template',
			array(
				'name'  => 'hemingway-blocks-clickable-posts',
				'label' => __( 'Make each post clickable', 'hemingway-blocks' ),
			)
		);

		register_block_style(
			array( 'core/archives', 'core/categories', 'core/page-list' ),
			array(
				'name'  => 'hemingway-blocks-list-separated',
				'label' => __( 'Separated items', 'hemingway-blocks' ),
			)
		);
	}
endif;

add_action( 'init', 'hemingway_blocks_block_styles' );


/**
 * Output a placeholder for featured images without an image.
 */
if ( ! function_exists( 'hemingway_blocks_featured_image_placeholder' ) ) :
	/**
	 * Wrap the render callback of the Post Featured Image block, so a block with the Placeholder block style outputs an
	 * empty figure when the post has no featured image, instead of nothing. The figure keeps the block's aspect ratio,
	 * width, height, border and link, and the block style's stylesheet gives it a background, so lists of posts stay
	 * aligned.
	 *
	 * @since Hemingway Blocks 1.0
	 *
	 * @param array  $args       The block type arguments.
	 * @param string $block_type The block type name, including namespace.
	 * @return array The filtered block type arguments.
	 */
	function hemingway_blocks_featured_image_placeholder( $args, $block_type ) {

		if ( 'core/post-featured-image' !== $block_type || empty( $args['render_callback'] ) ) {
			return $args;
		}

		$render_callback = $args['render_callback'];

		$args['render_callback'] = static function ( $attributes, $content, $block ) use ( $render_callback ) {

			$output = call_user_func( $render_callback, $attributes, $content, $block );

			if ( $output || ! isset( $block->context['postId'] ) || ! str_contains( $attributes['className'] ?? '', 'is-style-hemingway-blocks-featured-image-placeholder' ) ) {
				return $output;
			}

			$border = function_exists( 'get_block_core_post_featured_image_border_attributes' ) ? get_block_core_post_featured_image_border_attributes( $attributes ) : array();
			$styles = array( $border['style'] ?? '' );

			if ( ! empty( $attributes['aspectRatio'] ) && 'auto' !== $attributes['aspectRatio'] ) {
				$styles[] = 'aspect-ratio:' . $attributes['aspectRatio'];
			}

			foreach ( array( 'width', 'height' ) as $dimension ) {
				if ( ! empty( $attributes[ $dimension ] ) ) {
					$styles[] = $dimension . ':' . $attributes[ $dimension ];
				}
			}

			$wrapper_attributes = get_block_wrapper_attributes(
				array(
					'aria-hidden' => 'true',
					'class'       => trim( 'is-placeholder ' . ( $border['class'] ?? '' ) ),
					'style'       => safecss_filter_attr( implode( ';', array_filter( $styles ) ) ),
				)
			);

			// Link the placeholder like the image, but leave it out of the tab order and to screen readers, since the
			// post title next to it has the same link.
			$link = '';

			if ( ! empty( $attributes['isLink'] ) ) {
				$link = sprintf(
					'<a href="%1$s" target="%2$s"%3$s tabindex="-1"></a>',
					esc_url( get_the_permalink( $block->context['postId'] ) ),
					esc_attr( $attributes['linkTarget'] ?? '_self' ),
					! empty( $attributes['rel'] ) ? ' rel="' . esc_attr( $attributes['rel'] ) . '"' : ''
				);
			}

			return "<figure {$wrapper_attributes}>{$link}</figure>";
		};

		return $args;
	}
endif;

add_filter( 'register_block_type_args', 'hemingway_blocks_featured_image_placeholder', 10, 2 );


/**
 * Register icons.
 */
if ( ! function_exists( 'hemingway_blocks_icons' ) ) :
	/**
	 * Register the theme's icons in their own collection, for the Icon block. The stylesheets use the same files as masks.
	 *
	 * @since Hemingway Blocks 1.0
	 * @return void
	 */
	function hemingway_blocks_icons() {

		wp_register_icon_collection(
			'hemingway-blocks',
			array(
				'label' => __( 'Hemingway Blocks', 'hemingway-blocks' ),
			)
		);

		$hemingway_blocks_icons = array(
			'arrow-left'  => __( 'Arrow left', 'hemingway-blocks' ),
			'arrow-right' => __( 'Arrow right', 'hemingway-blocks' ),
			'arrow-up'    => __( 'Arrow up', 'hemingway-blocks' ),
			'comment'     => __( 'Comment', 'hemingway-blocks' ),
			'folder'      => __( 'Folder', 'hemingway-blocks' ),
			'quote'       => __( 'Quotation mark', 'hemingway-blocks' ),
			'slash'       => __( 'Slash', 'hemingway-blocks' ),
		);

		foreach ( $hemingway_blocks_icons as $icon_name => $label ) {
			wp_register_icon(
				'hemingway-blocks/' . $icon_name,
				array(
					'label'     => $label,
					'file_path' => get_template_directory() . '/assets/icons/' . $icon_name . '.svg',
				)
			);
		}
	}
endif;

add_action( 'init', 'hemingway_blocks_icons' );


/**
 * Register pattern categories.
 */
if ( ! function_exists( 'hemingway_blocks_pattern_categories' ) ) :
	/**
	 * Register the pattern categories: one with all of the theme's patterns, and one for the widget patterns (the sidebar
	 * and footer sections, which users can insert anywhere).
	 *
	 * @since Hemingway Blocks 1.0
	 * @return void
	 */
	function hemingway_blocks_pattern_categories() {

		register_block_pattern_category(
			'hemingway-blocks',
			array(
				'label'       => _x( 'Hemingway Blocks', 'Block pattern category', 'hemingway-blocks' ),
				'description' => __( 'All the patterns that come with the Hemingway Blocks theme.', 'hemingway-blocks' ),
			)
		);

		register_block_pattern_category(
			'hemingway-blocks-widgets',
			array(
				'label'       => _x( 'Widgets', 'Block pattern category', 'hemingway-blocks' ),
				'description' => __( 'Small sections for the sidebar and footer, like an introduction, recent posts, tags and a newsletter signup.', 'hemingway-blocks' ),
			)
		);
	}
endif;

add_action( 'init', 'hemingway_blocks_pattern_categories' );


/**
 * Enqueue block stylesheets.
 */
if ( ! function_exists( 'hemingway_blocks_block_stylesheets' ) ) :
	/**
	 * Enqueue custom block stylesheets
	 *
	 * @since Hemingway Blocks 1.0
	 * @return void
	 */
	function hemingway_blocks_block_stylesheets() {

		$theme_version = wp_get_theme( get_template() )->get( 'Version' );

		/* BLOCKS */

		$hemingway_blocks_styled_blocks = array(
			'core/accordion-heading'    => 'accordion-heading',
			'core/avatar'               => 'avatar',
			'core/breadcrumbs'          => 'breadcrumbs',
			'core/button'               => 'button',
			'core/calendar'             => 'calendar',
			'core/comments'             => 'comments',
			'core/comments-pagination'  => 'comments-pagination',
			'core/cover'                => 'cover',
			'core/details'              => 'details',
			'core/file'                 => 'file',
			'core/latest-comments'      => 'latest-comments',
			'core/latest-posts'         => 'latest-posts',
			'core/navigation'           => 'navigation',
			'core/playlist'             => 'playlist',
			'core/post-comments-form'   => 'post-comments-form',
			'core/post-comments-link'   => 'post-comments-link',
			'core/post-excerpt'         => 'post-excerpt',
			'core/post-featured-image'  => 'post-featured-image',
			'core/post-navigation-link' => 'post-navigation-link',
			'core/post-template'        => 'post-template',
			'core/post-terms'           => 'post-terms',
			'core/pullquote'            => 'pullquote',
			'core/query-pagination'     => 'query-pagination',
			'core/rss'                  => 'rss',
			'core/search'               => 'search',
			'core/separator'            => 'separator',
			'core/tab-list'             => 'tab-list',
			'core/table'                => 'table',
			'core/tag-cloud'            => 'tag-cloud',
			'core/term-count'           => 'term-count',
			'core/term-template'        => 'term-template',
		);

		foreach ( $hemingway_blocks_styled_blocks as $block_name_with_namespace => $block_name ) {
			wp_enqueue_block_style(
				$block_name_with_namespace,
				array(
					'handle' => 'hemingway-blocks-' . $block_name,
					'src'    => get_template_directory_uri() . '/assets/css/blocks/' . $block_name . '.css',
					'path'   => get_template_directory() . '/assets/css/blocks/' . $block_name . '.css',
					'ver'    => $theme_version,
				)
			);
		}

		/* DROPDOWNS */

		foreach ( array( 'core/archives', 'core/categories' ) as $block_name_with_namespace ) {
			wp_enqueue_block_style(
				$block_name_with_namespace,
				array(
					'handle' => 'hemingway-blocks-dropdown',
					'src'    => get_template_directory_uri() . '/assets/css/dropdown.css',
					'path'   => get_template_directory() . '/assets/css/dropdown.css',
					'ver'    => $theme_version,
				)
			);
		}

		/* BLOCK STYLES */

		foreach ( array( 'core/archives', 'core/categories', 'core/page-list' ) as $block_name_with_namespace ) {
			wp_enqueue_block_style(
				$block_name_with_namespace,
				array(
					'handle' => 'hemingway-blocks-list-separated',
					'src'    => get_template_directory_uri() . '/assets/css/block-styles/list-separated.css',
					'path'   => get_template_directory() . '/assets/css/block-styles/list-separated.css',
					'ver'    => $theme_version,
				)
			);
		}

		foreach ( array( 'core/query-title' ) as $block_name_with_namespace ) {
			wp_enqueue_block_style(
				$block_name_with_namespace,
				array(
					'handle' => 'hemingway-blocks-lines',
					'src'    => get_template_directory_uri() . '/assets/css/block-styles/lines.css',
					'path'   => get_template_directory() . '/assets/css/block-styles/lines.css',
					'ver'    => $theme_version,
				)
			);
		}
	}
endif;

add_action( 'init', 'hemingway_blocks_block_stylesheets' );


/**
 * Get the copyright text for the footer, with the current year.
 *
 * @since Hemingway Blocks 1.0
 * @return string
 */
function hemingway_blocks_get_copyright() {
	/* translators: %s: Current year. */
	return sprintf( _x( '© %s', 'Copyright notice in the footer', 'hemingway-blocks' ), wp_date( 'Y' ) );
}


/**
 * Register a block bindings source for the copyright text, so the year in the footer stays current after the footer is edited.
 *
 * @since Hemingway Blocks 1.0
 * @return void
 */
function hemingway_blocks_register_block_bindings() {
	register_block_bindings_source(
		'hemingway-blocks/copyright',
		array(
			'label'              => __( 'Copyright', 'hemingway-blocks' ),
			'get_value_callback' => 'hemingway_blocks_get_copyright',
		)
	);
}
add_action( 'init', 'hemingway_blocks_register_block_bindings' );


/**
 * Enqueue the script that shows the theme's block bindings values in the editor.
 *
 * @since Hemingway Blocks 1.0
 * @return void
 */
function hemingway_blocks_enqueue_block_bindings_script() {
	wp_enqueue_script( 'hemingway-blocks-block-bindings', get_template_directory_uri() . '/assets/js/block-bindings.js', array( 'wp-blocks' ), wp_get_theme( get_template() )->get( 'Version' ), true );
	wp_add_inline_script( 'hemingway-blocks-block-bindings', 'window.hemingwayBlocksBindings = ' . wp_json_encode( array( 'copyright' => hemingway_blocks_get_copyright() ) ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'hemingway_blocks_enqueue_block_bindings_script' );


/**
 * Give the heading font size classes the typography of the matching heading level.
 *
 * Elements with a .has-heading-{level}-font-size class get the typography of that heading level from the global
 * styles (theme.json merged with changes made in the Site Editor), except the font size, which the class sets. The
 * Details summary gets the Heading 6 typography, font size included, and the header cells of tables and calendars and
 * the calendar caption get it except the font size. The styles are generated, so they stay in sync when the heading
 * styles change.
 *
 * @since Hemingway Blocks 1.0
 * @return void
 */
function hemingway_blocks_heading_font_size_styles() {

	$css = '';

	foreach ( range( 1, 6 ) as $level ) {

		// The shared heading styles, overridden by the styles for this level.
		$typography = array_merge(
			(array) wp_get_global_styles( array( 'elements', 'heading', 'typography' ) ),
			(array) wp_get_global_styles( array( 'elements', 'h' . $level, 'typography' ) )
		);

		// The Details summary gets all of the Heading 6 typography, font size included.
		if ( 6 === $level && $typography ) {
			$summary_styles = wp_style_engine_get_styles(
				array( 'typography' => $typography ),
				array( 'selector' => ':root :where(.wp-block-details summary)' )
			);

			if ( ! empty( $summary_styles['css'] ) ) {
				$css .= $summary_styles['css'];
			}

			// The header cells of tables and calendars, and the calendar caption, get the Heading 6 typography except the font
			// size, which table.css and calendar.css set in em, so it follows the font size of the table. The calendar selector
			// is stronger than :where(), to override the font weight from Core.
			$table_styles = wp_style_engine_get_styles(
				array( 'typography' => array_diff_key( $typography, array( 'fontSize' => true ) ) ),
				array( 'selector' => ':root :where(.wp-block-calendar caption, .wp-block-table th), .wp-block-calendar table th' )
			);

			if ( ! empty( $table_styles['css'] ) ) {
				$css .= $table_styles['css'];
			}
		}

		// The class sets the font size.
		unset( $typography['fontSize'] );

		if ( ! $typography ) {
			continue;
		}

		$styles = wp_style_engine_get_styles(
			array( 'typography' => $typography ),
			array( 'selector' => ':root :where(.has-heading-' . $level . '-font-size)' )
		);

		if ( ! empty( $styles['css'] ) ) {
			$css .= $styles['css'];
		}

		// The post navigation label follows the Heading 6 weight, letter spacing and case, which style variations can change.
		if ( 6 === $level ) {
			$label_styles = wp_style_engine_get_styles(
				array( 'typography' => array_intersect_key( $typography, array_flip( array( 'fontWeight', 'letterSpacing', 'textTransform' ) ) ) ),
				array( 'selector' => ':root :where(.is-style-hemingway-blocks-post-navigation-link .post-navigation-link__label, .is-style-hemingway-blocks-post-navigation-link > a.block-editor-rich-text__editable)' )
			);

			if ( ! empty( $label_styles['css'] ) ) {
				$css .= $label_styles['css'];
			}
		}
	}

	if ( ! $css ) {
		return;
	}

	wp_register_style( 'hemingway-blocks-heading-font-sizes', false, array(), wp_get_theme( get_template() )->get( 'Version' ) );
	wp_add_inline_style( 'hemingway-blocks-heading-font-sizes', $css );
	wp_enqueue_style( 'hemingway-blocks-heading-font-sizes' );
}
add_action( 'enqueue_block_assets', 'hemingway_blocks_heading_font_size_styles' );


/**
 * Render the site title as a paragraph instead of a heading on all pages except the blog.
 *
 * On other pages, a static front page included, the page has its own main heading, like the post title or the archive
 * title. Only applies when the Site Title block uses its default heading level (H1), so a level chosen in the editor is
 * respected.
 *
 * @since Hemingway Blocks 1.0
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block, including name and attributes.
 * @return string The filtered block content.
 */
function hemingway_blocks_site_title_tag( $block_content, $block ) {

	if ( is_home() ) {
		return $block_content;
	}

	if ( isset( $block['attrs']['level'] ) && 1 !== (int) $block['attrs']['level'] ) {
		return $block_content;
	}

	return preg_replace( array( '/^(\s*)<h1\b/', '/<\/h1>(\s*)$/' ), array( '$1<p', '</p>$1' ), $block_content );
}
add_filter( 'render_block_core/site-title', 'hemingway_blocks_site_title_tag', 10, 2 );


/**
 * Make the site logo the main heading on the blog when it replaces the site title in the header.
 *
 * WordPress sets the site title as the image's alternative text, if it has none, so the heading has the same text as
 * the site title. A site title that is hidden on desktop doesn't count.
 *
 * @since Hemingway Blocks 1.0.2
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block, including name and attributes.
 * @return string The filtered block content.
 */
function hemingway_blocks_site_logo_heading( $block_content, $block ) {

	if ( ! is_home() || 'header' !== ( $block['attrs']['area'] ?? $block['attrs']['tagName'] ?? '' ) ) {
		return $block_content;
	}

	if ( preg_match( '/<h1\b(?![^>]*\bwp-block-hidden-desktop\b)/', $block_content ) ) {
		return $block_content;
	}

	return preg_replace( '/<div\b([^>]*\bwp-block-site-logo\b[^>]*)>(.*?)<\/div>/s', '<h1$1>$2</h1>', $block_content );
}
add_filter( 'render_block_core/template-part', 'hemingway_blocks_site_logo_heading', 10, 2 );


/**
 * Bring the right menu along from a classic theme, like Hemingway.
 *
 * Without menu locations, WordPress shows the newest menu in the Navigation block, and not the one the old theme used.
 * The location is only registered right after the switch, before WordPress maps the old theme's menus to it at the
 * default priority, so it doesn't add a Menus page to the admin.
 *
 * @since Hemingway Blocks 1.0.2
 */
function hemingway_blocks_map_classic_menu() {
	register_nav_menus( array( 'primary' => __( 'Primary Menu', 'hemingway-blocks' ) ) );
}
add_action( 'after_switch_theme', 'hemingway_blocks_map_classic_menu', 1 );


/**
 * Make the comment form title an H2, at the size of an H3.
 *
 * WordPress renders it as an H3, which skips a level on posts without an H2 in the content and no comments yet. As an
 * H2, it sits at the same level as the comments title above it, and it keeps the size of the comments title.
 *
 * @since Hemingway Blocks 1.0
 *
 * @param array $defaults The default comment form arguments.
 * @return array The filtered comment form arguments.
 */
function hemingway_blocks_comment_form_title( $defaults ) {
	$defaults['title_reply_before'] = '<h2 id="reply-title" class="comment-reply-title has-heading-3-font-size">';
	$defaults['title_reply_after']  = '</h2>';
	return $defaults;
}
add_filter( 'comment_form_defaults', 'hemingway_blocks_comment_form_title' );


/**
 * Show only the number in the Comments Link block with the "Icon and count" style.
 *
 * The block's own text, like "2 comments on Post title", moves into screen reader text, so screen readers still hear
 * the full link text. The icon is drawn by the block style's stylesheet.
 *
 * @since Hemingway Blocks 1.0
 *
 * @param string   $block_content The block content.
 * @param array    $block         The full block, including name and attributes.
 * @param WP_Block $instance      The block instance.
 * @return string The filtered block content.
 */
function hemingway_blocks_comments_link_count( $block_content, $block, $instance ) {

	if ( '' === $block_content || empty( $block['attrs']['className'] ) || ! str_contains( $block['attrs']['className'], 'is-style-hemingway-blocks-comments-link-count' ) ) {
		return $block_content;
	}

	if ( empty( $instance->context['postId'] ) ) {
		return $block_content;
	}

	$count = number_format_i18n( get_comments_number( $instance->context['postId'] ) );

	return preg_replace_callback(
		'/(<a\b[^>]*>)(.*?)(<\/a>)/s',
		function ( $matches ) use ( $count ) {
			return $matches[1] . '<span aria-hidden="true">' . esc_html( $count ) . '</span><span class="screen-reader-text">' . esc_html( wp_strip_all_tags( $matches[2] ) ) . '</span>' . $matches[3];
		},
		$block_content,
		1
	);
}
add_filter( 'render_block_core/post-comments-link', 'hemingway_blocks_comments_link_count', 10, 3 );


/**
 * Style the "more" link as a button, with "Continue reading" as its default text.
 *
 * The More block outputs a classic link with no block wrapper, so theme.json can't reach it. The element button class
 * gives it the button styles from the global styles, like in the classic theme. Custom text set in the More block is
 * kept. WordPress wraps only its default "(more…)" text in a span with an aria-label ("Continue reading [title]"), so
 * that span is how the default text is recognized, in any language. The aria-label stays.
 *
 * @since Hemingway Blocks 1.0
 *
 * @param string $more_link      The "more" link markup.
 * @param string $more_link_text The text of the link.
 * @return string The filtered "more" link markup.
 */
function hemingway_blocks_more_link( $more_link, $more_link_text ) {

	$more_link = str_replace( 'class="more-link"', 'class="more-link wp-element-button"', $more_link );

	if ( str_contains( $more_link_text, '<span aria-label=' ) ) {
		$more_link = preg_replace( '#(<span aria-label="[^"]*">).*?(</span>)#s', '${1}' . esc_html__( 'Continue reading', 'hemingway-blocks' ) . '${2}', $more_link, 1 );
	}

	// WordPress only adds a paragraph around the link in posts without blocks. Without one, the space above it is smaller.
	if ( has_blocks() ) {
		$more_link = '<p>' . $more_link . '</p>';
	}

	return $more_link;
}
add_filter( 'the_content_more_link', 'hemingway_blocks_more_link', 10, 2 );


/**
 * Keep track of whether blocks are rendered inside the Post List Item template part.
 *
 * The part holds each post on the blog, archives and search results. Like in Hemingway, posts with the aside, quote
 * and video formats show their content there without a featured image or a visible title.
 *
 * @since Hemingway Blocks 1.0
 *
 * @param int $change 1 when the part starts rendering, -1 when it's done, 0 to read the depth.
 * @return int How many Post List Item parts are being rendered.
 */
function hemingway_blocks_post_list_item_depth( $change = 0 ) {
	static $depth = 0;

	$depth = max( 0, $depth + $change );
	return $depth;
}

/**
 * Note when the Post List Item template part starts rendering.
 *
 * @since Hemingway Blocks 1.0
 *
 * @param string|null $pre_render   The pre-rendered content, or null.
 * @param array       $parsed_block The block being rendered.
 * @return string|null The unchanged pre-rendered content.
 */
function hemingway_blocks_post_list_item_start( $pre_render, $parsed_block ) {
	if ( 'core/template-part' === $parsed_block['blockName'] && isset( $parsed_block['attrs']['slug'] ) && 'post-list-item' === $parsed_block['attrs']['slug'] ) {
		hemingway_blocks_post_list_item_depth( 1 );
	}
	return $pre_render;
}
add_filter( 'pre_render_block', 'hemingway_blocks_post_list_item_start', 10, 2 );

/**
 * Note when the Post List Item template part is done rendering.
 *
 * @since Hemingway Blocks 1.0
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block, including name and attributes.
 * @return string The unchanged block content.
 */
function hemingway_blocks_post_list_item_end( $block_content, $block ) {
	if ( isset( $block['attrs']['slug'] ) && 'post-list-item' === $block['attrs']['slug'] ) {
		hemingway_blocks_post_list_item_depth( -1 );
	}
	return $block_content;
}
add_filter( 'render_block_core/template-part', 'hemingway_blocks_post_list_item_end', 10, 2 );

/**
 * Whether a post in a Post List Item part has one of the formats that are shown without a title and image. If so,
 * the stylesheet for these formats is loaded too.
 *
 * @since Hemingway Blocks 1.0
 *
 * @param WP_Block $instance The block instance.
 * @return bool True for aside, quote and video posts inside the part.
 */
function hemingway_blocks_is_format_in_post_list( $instance ) {
	if ( ! hemingway_blocks_post_list_item_depth() || empty( $instance->context['postId'] ) ) {
		return false;
	}
	if ( ! in_array( get_post_format( $instance->context['postId'] ), array( 'aside', 'quote', 'video' ), true ) ) {
		return false;
	}

	// Block templates render before wp_head, so the stylesheet still loads in the head.
	wp_enqueue_style( 'hemingway-blocks-post-formats', get_template_directory_uri() . '/assets/css/post-formats.css', array(), wp_get_theme( get_template() )->get( 'Version' ) );

	return true;
}

/**
 * Hide the title of aside, quote and video posts in post lists, but keep it for screen readers.
 *
 * The title keeps its heading level, without the link, so every post in the list still has a heading.
 *
 * @since Hemingway Blocks 1.0
 *
 * @param string   $block_content The block content.
 * @param array    $block         The full block, including name and attributes.
 * @param WP_Block $instance      The block instance.
 * @return string The filtered block content.
 */
function hemingway_blocks_post_format_title( $block_content, $block, $instance ) {
	if ( '' === $block_content || ! hemingway_blocks_is_format_in_post_list( $instance ) ) {
		return $block_content;
	}

	$level = isset( $block['attrs']['level'] ) ? (int) $block['attrs']['level'] : 2;
	$tag   = 0 === $level ? 'p' : 'h' . min( 6, max( 1, $level ) );

	return sprintf(
		'<%1$s class="wp-block-post-title screen-reader-text">%2$s</%1$s>',
		$tag,
		esc_html( wp_strip_all_tags( get_the_title( $instance->context['postId'] ) ) )
	);
}
add_filter( 'render_block_core/post-title', 'hemingway_blocks_post_format_title', 10, 3 );

/**
 * Leave out the featured image of aside, quote and video posts in post lists.
 *
 * @since Hemingway Blocks 1.0
 *
 * @param string   $block_content The block content.
 * @param array    $block         The full block, including name and attributes.
 * @param WP_Block $instance      The block instance.
 * @return string The filtered block content.
 */
function hemingway_blocks_post_format_featured_image( $block_content, $block, $instance ) {
	return hemingway_blocks_is_format_in_post_list( $instance ) ? '' : $block_content;
}
add_filter( 'render_block_core/post-featured-image', 'hemingway_blocks_post_format_featured_image', 10, 3 );
